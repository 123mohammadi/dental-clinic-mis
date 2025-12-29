<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreDoctorRequest;
use App\Http\Requests\UpdateDoctorRequest;
use App\Models\Doctor;
use App\Models\User;
use App\Models\AuditLog;
use App\Models\Appointment;
use App\Models\Treatment;
use App\Models\TreatmentFollowUp;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;

class DoctorController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $specialization = $request->get('specialization');
        $status = $request->get('status');
        $perPage = $request->get('per_page', 15);

        try {
            $doctors = Doctor::query()
                ->with(['user', 'salary'])
                ->when($search, function($query) use ($search) {
                    $query->whereHas('user', function($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%")
                          ->orWhere('email', 'like', "%{$search}%");
                    });
                })
                ->when($specialization, function($query) use ($specialization) {
                    $query->where('primary_specialization', $specialization)
                          ->orWhereJsonContains('specializations', $specialization);
                })
                ->when($status, function($query) use ($status) {
                    $query->whereHas('user', function($q) use ($status) {
                        $q->where('is_active', $status === 'active');
                    });
                })
                ->active()
                ->latest()
                ->paginate($perPage);
            
            // Load appointments and treatments separately to avoid N+1 queries
            $doctors->load([
                'appointments' => function($q) {
                    $q->latest()->limit(2)->with('patient');
                },
                'treatments' => function($q) {
                    $q->latest()->limit(2)->with(['patient', 'treatmentType']);
                }
            ]);
        } catch (\Exception $e) {
            // If doctors table doesn't exist, return empty paginated collection
            $doctors = new \Illuminate\Pagination\LengthAwarePaginator([], 0, $perPage);
        }

        return view('doctors.index', compact('doctors', 'search', 'specialization', 'status', 'perPage'));
    }

    public function create()
    {
        return view('doctors.create');
    }

    public function store(StoreDoctorRequest $request)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $request) {
            // Create user first
            $userData = [
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => bcrypt($validated['password']),
                'phone' => $validated['phone'] ?? null,
                'role' => 'doctor',
                'is_active' => true,
            ];

            if ($request->hasFile('profile_photo')) {
                $userData['profile_photo'] = $request->file('profile_photo')->store('doctors', 'public');
            }

            $user = User::create($userData);

            // Generate doctor ID
            $doctorId = 'DOC-' . str_pad($user->id, 4, '0', STR_PAD_LEFT);

            // Create doctor profile
            $doctorData = array_merge($validated, [
                'user_id' => $user->id,
                'doctor_id' => $doctorId,
            ]);

            unset($doctorData['name'], $doctorData['email'], $doctorData['password'], $doctorData['phone'], $doctorData['profile_photo']);

            $doctor = Doctor::create($doctorData);

            // Audit Log
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'created',
                'model_type' => 'Doctor',
                'model_id' => $doctor->id,
                'old_values' => null,
                'new_values' => array_merge($userData, $doctorData),
                'ip_address' => $request->ip(),
            ]);
        });

        return redirect()->route('doctors.index')->with('success', 'د ډاکټر پروفایل په بریالیتوب سره اضافه شو!');
    }

    public function show(Doctor $doctor)
    {
        $doctor->load(['user', 'salary.procedures', 'salary.calculations' => function($q) {
            $q->latest()->limit(3);
        }, 'appointments' => function($q) {
            $q->latest()->limit(10);
        }, 'treatments' => function($q) {
            $q->latest()->limit(10);
        }, 'patients' => function($q) {
            $q->distinct()->limit(10);
        }]);

        // Get statistics
        $stats = [
            'total_appointments' => $doctor->appointments()->count(),
            'total_treatments' => $doctor->treatments()->count(),
            'total_patients' => $doctor->patients()->distinct()->count(),
            'pending_followups' => TreatmentFollowUp::whereHas('treatment', function($q) use ($doctor) {
                $q->where('doctor_id', $doctor->user_id);
            })->where('status', 'pending')->count(),
            'completed_treatments' => $doctor->treatments()->where('status', 'completed')->count(),
        ];

        return view('doctors.show', compact('doctor', 'stats'));
    }

    public function edit(Doctor $doctor)
    {
        return view('doctors.edit', compact('doctor'));
    }

    public function update(UpdateDoctorRequest $request, Doctor $doctor)
    {
        $validated = $request->validated();

        DB::transaction(function () use ($validated, $request, $doctor) {
            $oldValues = array_merge($doctor->user->toArray(), $doctor->toArray());
            // Update user data
            $userData = [];
            if (isset($validated['name'])) $userData['name'] = $validated['name'];
            if (isset($validated['email'])) $userData['email'] = $validated['email'];
            if (isset($validated['phone'])) $userData['phone'] = $validated['phone'];
            if (isset($validated['password'])) $userData['password'] = bcrypt($validated['password']);

            if ($request->hasFile('profile_photo')) {
                if ($doctor->user->profile_photo) {
                    Storage::disk('public')->delete($doctor->user->profile_photo);
                }
                $userData['profile_photo'] = $request->file('profile_photo')->store('doctors', 'public');
            }

            if (!empty($userData)) {
                $doctor->user->update($userData);
            }

            // Update doctor data
            $doctorData = $validated;
            unset($doctorData['name'], $doctorData['email'], $doctorData['password'], $doctorData['phone'], $doctorData['profile_photo']);

            $doctor->update($doctorData);

            // Audit Log
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'updated',
                'model_type' => 'Doctor',
                'model_id' => $doctor->id,
                'old_values' => json_encode($oldValues),
                'new_values' => json_encode(array_merge($userData, $doctorData)),
                'ip_address' => $request->ip(),
            ]);
        });

        return redirect()->route('doctors.index')->with('success', 'د ډاکټر پروفایل تازه شو!');
    }

    public function destroy(Request $request, Doctor $doctor)
    {
        DB::transaction(function () use ($doctor, $request) {
            $oldValues = array_merge($doctor->user->toArray(), $doctor->toArray());
            // Soft delete - deactivate user
            $doctor->user->update(['is_active' => false]);

            // Audit Log
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'soft_deleted',
                'model_type' => 'Doctor',
                'model_id' => $doctor->id,
                'old_values' => json_encode($oldValues),
                'new_values' => json_encode(['is_active' => false]),
                'ip_address' => $request->ip(),
            ]);
        });

        return redirect()->route('doctors.index')->with('success', 'ډاکټر غیر فعال شو!');
    }

    public function dashboard(Request $request)
    {
        $doctor = Auth::user()->doctor;

        if (!$doctor) {
            // Create a basic doctor profile if it doesn't exist
            $doctorId = 'DOC-' . str_pad(Auth::id(), 4, '0', STR_PAD_LEFT);
            $doctor = Doctor::create([
                'user_id' => Auth::id(),
                'doctor_id' => $doctorId,
                'gender' => 'male',
                'date_of_birth' => '1990-01-01',
                'address' => 'Default Address',
                'hire_date' => now()->format('Y-m-d'),
                'primary_specialization' => 'general_dentist',
                'specializations' => ['general_dentist'],
                'specialization_level' => 'junior',
                'working_days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'],
                'start_time' => '09:00',
                'end_time' => '17:00',
                'can_edit_own_profile' => true,
                'can_view_own_patients_only' => false,
            ]);
        }

        $today = Carbon::today();
        $thisWeek = Carbon::now()->startOfWeek();
        $thisMonth = Carbon::now()->startOfMonth();

        // Today's appointments
        $todayAppointments = $doctor->appointments()
            ->whereDate('appointment_date', $today)
            ->with('patient')
            ->orderBy('start_time')
            ->get();

        // This week's appointments
        $weekAppointments = $doctor->appointments()
            ->whereBetween('appointment_date', [$thisWeek, $thisWeek->copy()->endOfWeek()])
            ->count();

        // Pending follow-ups
        $pendingFollowups = TreatmentFollowUp::whereHas('treatment', function($q) use ($doctor) {
                $q->where('doctor_id', $doctor->user_id);
            })
            ->where('status', 'pending')
            ->with('treatment.patient')
            ->limit(5)
            ->get();

        // Recent treatments
        $recentTreatments = $doctor->treatments()
            ->with('patient')
            ->latest()
            ->limit(5)
            ->get();

        // Statistics
        $stats = [
            'today_appointments' => $todayAppointments->count(),
            'week_appointments' => $weekAppointments,
            'month_appointments' => $doctor->appointments()->whereMonth('appointment_date', $thisMonth->month)->count(),
            'total_patients' => $doctor->patients()->distinct()->count(),
            'pending_followups' => $pendingFollowups->count(),
            'completed_treatments' => $doctor->treatments()->where('status', 'completed')->count(),
            'no_show_rate' => $this->calculateNoShowRate($doctor),
        ];

        return view('doctors.dashboard', compact(
            'doctor', 'todayAppointments', 'pendingFollowups',
            'recentTreatments', 'stats'
        ));
    }

    private function calculateNoShowRate(Doctor $doctor)
    {
        $totalAppointments = $doctor->appointments()->count();
        if ($totalAppointments == 0) return 0;

        $noShowCount = $doctor->appointments()->where('status', 'no_show')->count();
        return round(($noShowCount / $totalAppointments) * 100, 1);
    }
}