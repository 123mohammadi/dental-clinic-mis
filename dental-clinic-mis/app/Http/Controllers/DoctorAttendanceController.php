<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\DoctorAttendance;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class DoctorAttendanceController extends Controller
{
    public function index(Request $request)
    {
        $doctorId = $request->get('doctor_id');
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);
        $perPage = $request->get('per_page', 15);

        $attendances = DoctorAttendance::query()
            ->with('doctor.user')
            ->when($doctorId, function($query) use ($doctorId) {
                $query->where('doctor_id', $doctorId);
            })
            ->forMonth($year, $month)
            ->latest('date')
            ->paginate($perPage);

        $doctors = Doctor::active()->with('user')->get();

        return view('doctor-attendances.index', compact('attendances', 'doctors', 'doctorId', 'month', 'year', 'perPage'));
    }

    public function create()
    {
        $doctors = Doctor::active()->with('user')->get();
        return view('doctor-attendances.create', compact('doctors'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'date' => 'required|date',
            'shift' => 'required|in:morning,evening,night',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i|after:check_in',
            'status' => 'required|in:present,absent,leave,half_day',
            'notes' => 'nullable|string',
        ]);

        // Check if attendance already exists for this doctor, date, and shift
        $existing = DoctorAttendance::where('doctor_id', $request->doctor_id)
            ->where('date', $request->date)
            ->where('shift', $request->shift)
            ->first();

        if ($existing) {
            return back()->withErrors(['date' => 'د دې ډاکټر لپاره د دې نیټې او شفټ لپاره حاضری لا دمخه ثبت شوې ده.'])->withInput();
        }

        $attendance = DoctorAttendance::create([
            'doctor_id' => $request->doctor_id,
            'date' => $request->date,
            'shift' => $request->shift,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'status' => $request->status,
            'notes' => $request->notes,
            'created_by' => Auth::id(),
        ]);

        // Calculate late minutes and working hours
        if ($attendance->check_in) {
            $attendance->late_minutes = $attendance->calculateLateMinutes();
            $attendance->save();
        }

        return redirect()->route('doctor-attendances.index')->with('success', 'د ډاکټر حاضری په بریالیتوب سره اضافه شوه!');
    }

    public function checkIn(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'shift' => 'required|in:morning,evening,night',
        ]);

        $doctorId = $request->doctor_id;
        $shift = $request->shift;
        $today = Carbon::today();
        $now = Carbon::now();

        // Check if already checked in for this shift today
        $existing = DoctorAttendance::where('doctor_id', $doctorId)
            ->where('date', $today)
            ->where('shift', $shift)
            ->first();

        if ($existing && $existing->check_in) {
            return response()->json(['message' => 'Already checked in for this shift'], 400);
        }

        DB::transaction(function () use ($doctorId, $today, $now, $shift, $existing, $request) {
            if ($existing) {
                $existing->update([
                    'check_in' => $now->format('H:i:s'),
                    'status' => 'present',
                    'late_minutes' => $existing->calculateLateMinutes(),
                    'clinic_id' => $request->clinic_id,
                    'department' => $request->department,
                    'created_by' => Auth::id(),
                ]);
            } else {
                $attendance = DoctorAttendance::create([
                    'doctor_id' => $doctorId,
                    'date' => $today,
                    'shift' => $shift,
                    'check_in' => $now->format('H:i:s'),
                    'status' => 'present',
                    'clinic_id' => $request->clinic_id,
                    'department' => $request->department,
                    'created_by' => Auth::id(),
                    'late_minutes' => 0, // Will calculate after create
                ]);
                $attendance->update(['late_minutes' => $attendance->calculateLateMinutes()]);
            }
        });

        // Send notification if late
        $attendance = DoctorAttendance::where('doctor_id', $doctorId)
            ->where('date', $today)
            ->where('shift', $shift)
            ->first();

        if ($attendance && $attendance->late_minutes > 0) {
            $this->sendLateNotification($attendance);
        }

        return response()->json(['message' => 'Checked in successfully']);
    }

    public function checkOut(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'shift' => 'required|in:morning,evening,night',
        ]);

        $doctorId = $request->doctor_id;
        $shift = $request->shift;
        $today = Carbon::today();
        $now = Carbon::now();

        $attendance = DoctorAttendance::where('doctor_id', $doctorId)
            ->where('date', $today)
            ->where('shift', $shift)
            ->first();

        if (!$attendance || !$attendance->check_in) {
            return response()->json(['message' => 'Not checked in for this shift'], 400);
        }

        if ($attendance->check_out) {
            return response()->json(['message' => 'Already checked out for this shift'], 400);
        }

        $attendance->update([
            'check_out' => $now->format('H:i:s'),
            'updated_by' => Auth::id(),
        ]);

        // Send notification if early departure
        if ($attendance->isEarlyDeparture()) {
            $this->sendEarlyDepartureNotification($attendance);
        }

        return response()->json(['message' => 'Checked out successfully']);
    }

    public function show(DoctorAttendance $attendance)
    {
        $attendance->load('doctor.user');
        return view('doctor-attendances.show', compact('attendance'));
    }

    public function edit(DoctorAttendance $attendance)
    {
        $doctors = Doctor::active()->with('user')->get();
        return view('doctor-attendances.edit', compact('attendance', 'doctors'));
    }

    public function update(Request $request, DoctorAttendance $attendance)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'date' => 'required|date',
            'shift' => 'required|in:morning,evening,night',
            'check_in' => 'nullable|date_format:H:i',
            'check_out' => 'nullable|date_format:H:i|after:check_in',
            'status' => 'required|in:present,absent,leave,half_day',
            'notes' => 'nullable|string',
        ]);

        // Check if another attendance exists for this doctor, date, and shift (excluding current)
        $existing = DoctorAttendance::where('doctor_id', $request->doctor_id)
            ->where('date', $request->date)
            ->where('shift', $request->shift)
            ->where('id', '!=', $attendance->id)
            ->first();

        if ($existing) {
            return back()->withErrors(['date' => 'د دې ډاکټر لپاره د دې نیټې او شفټ لپاره حاضری لا دمخه ثبت شوې ده.'])->withInput();
        }

        $attendance->update([
            'doctor_id' => $request->doctor_id,
            'date' => $request->date,
            'shift' => $request->shift,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'status' => $request->status,
            'notes' => $request->notes,
            'updated_by' => Auth::id(),
        ]);

        // Recalculate late minutes and working hours
        if ($attendance->check_in) {
            $attendance->late_minutes = $attendance->calculateLateMinutes();
            $attendance->save();
        }

        return redirect()->route('doctor-attendances.index')->with('success', 'د ډاکټر حاضری تازه شوه!');
    }

    public function reports(Request $request)
    {
        // Check if user is admin
        if (Auth::user()->role !== 'admin') {
            abort(403, 'You do not have permission to view this page.');
        }

        $doctorId = $request->get('doctor_id');
        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);

        $attendances = DoctorAttendance::query()
            ->with('doctor.user')
            ->when($doctorId, function($query) use ($doctorId) {
                $query->where('doctor_id', $doctorId);
            })
            ->forMonth($year, $month)
            ->get();

        // Calculate statistics
        $stats = [
            'total_days' => $attendances->count(),
            'present_days' => $attendances->where('status', 'present')->count(),
            'absent_days' => $attendances->where('status', 'absent')->count(),
            'leave_days' => $attendances->where('status', 'leave')->count(),
            'half_days' => $attendances->where('status', 'half_day')->count(),
            'total_late_minutes' => $attendances->sum('late_minutes'),
            'average_working_hours' => $attendances->where('status', 'present')->avg('working_hours') ?? 0,
        ];

        $doctors = Doctor::active()->with('user')->get();

        return view('doctor-attendances.reports', compact('attendances', 'stats', 'doctors', 'doctorId', 'month', 'year'));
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

        $month = $request->get('month', Carbon::now()->month);
        $year = $request->get('year', Carbon::now()->year);

        $attendances = $doctor->attendances()
            ->forMonth($year, $month)
            ->orderBy('date')
            ->get();

        $stats = [
            'present_days' => $attendances->where('status', 'present')->count(),
            'absent_days' => $attendances->where('status', 'absent')->count(),
            'leave_days' => $attendances->where('status', 'leave')->count(),
            'total_late_minutes' => $attendances->sum('late_minutes'),
            'average_working_hours' => $attendances->where('status', 'present')->avg('working_hours') ?? 0,
        ];

        // Today's attendance
        $todayAttendance = $doctor->attendances()->forDate(Carbon::today())->first();

        return view('doctor-attendances.dashboard', compact('doctor', 'attendances', 'stats', 'todayAttendance', 'month', 'year'));
    }

    public function markLeave(Request $request)
    {
        $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'date' => 'required|date',
            'shift' => 'required|in:morning,evening,night',
            'type' => 'required|in:leave,half_day',
        ]);

        $attendance = DoctorAttendance::firstOrCreate([
            'doctor_id' => $request->doctor_id,
            'date' => $request->date,
            'shift' => $request->shift,
        ]);

        $attendance->update([
            'status' => $request->type,
            'notes' => $request->notes ?? null,
            'created_by' => Auth::id(),
        ]);

        return response()->json(['message' => 'Leave marked successfully']);
    }

    public function approveAttendance(Request $request, DoctorAttendance $attendance)
    {
        $this->authorize('approve', $attendance);

        $request->validate([
            'notes' => 'nullable|string',
        ]);

        $attendance->update([
            'approved_by' => Auth::id(),
            'notes' => $request->notes,
        ]);

        return response()->json(['message' => 'Attendance approved successfully']);
    }

    public function lockAttendance(Request $request, DoctorAttendance $attendance)
    {
        $this->authorize('lock', $attendance);

        $attendance->update([
            'locked_at' => now(),
        ]);

        return response()->json(['message' => 'Attendance locked successfully']);
    }

    public function bulkMarkAbsent(Request $request)
    {
        $request->validate([
            'doctor_ids' => 'required|array',
            'doctor_ids.*' => 'exists:doctors,id',
            'date' => 'required|date',
            'shift' => 'required|in:morning,evening,night',
        ]);

        $date = Carbon::parse($request->date);

        foreach ($request->doctor_ids as $doctorId) {
            DoctorAttendance::firstOrCreate([
                'doctor_id' => $doctorId,
                'date' => $date,
                'shift' => $request->shift,
            ], [
                'status' => 'absent',
                'created_by' => Auth::id(),
            ]);
        }

        // Send absence notifications
        $this->sendBulkAbsenceNotifications($request->doctor_ids, $date, $request->shift);

        return response()->json(['message' => 'Absences marked successfully']);
    }

    // Notification Methods
    private function sendLateNotification(DoctorAttendance $attendance)
    {
        $message = "Dr. {$attendance->doctor->user->name} was late for {$attendance->shift} shift on {$attendance->date->format('Y-m-d')} by {$attendance->late_minutes} minutes.";

        Notification::create([
            'user_id' => null, // System notification
            'type' => 'late_arrival',
            'title' => 'Late Arrival Alert',
            'message' => $message,
            'data' => ['attendance_id' => $attendance->id],
        ]);
    }

    private function sendEarlyDepartureNotification(DoctorAttendance $attendance)
    {
        $minutes = $attendance->getEarlyDepartureMinutes();
        $message = "Dr. {$attendance->doctor->user->name} left early for {$attendance->shift} shift on {$attendance->date->format('Y-m-d')} by {$minutes} minutes.";

        Notification::create([
            'user_id' => null,
            'type' => 'early_departure',
            'title' => 'Early Departure Alert',
            'message' => $message,
            'data' => ['attendance_id' => $attendance->id],
        ]);
    }

    private function sendBulkAbsenceNotifications(array $doctorIds, Carbon $date, string $shift)
    {
        $doctors = Doctor::whereIn('id', $doctorIds)->with('user')->get();

        foreach ($doctors as $doctor) {
            $message = "Dr. {$doctor->user->name} is marked absent for {$shift} shift on {$date->format('Y-m-d')}.";

            Notification::create([
                'user_id' => null,
                'type' => 'absence_alert',
                'title' => 'Absence Alert',
                'message' => $message,
                'data' => ['doctor_id' => $doctor->id, 'date' => $date->toDateString(), 'shift' => $shift],
            ]);
        }
    }

    public function sendWeeklySummary()
    {
        $startOfWeek = Carbon::now()->startOfWeek();
        $endOfWeek = Carbon::now()->endOfWeek();

        $attendances = DoctorAttendance::with('doctor.user')
            ->whereBetween('date', [$startOfWeek, $endOfWeek])
            ->get();

        $summary = $this->generateWeeklySummary($attendances);

        // Send email or notification with summary
        // For now, create a system notification
        Notification::create([
            'user_id' => null,
            'type' => 'weekly_summary',
            'title' => 'Weekly Attendance Summary',
            'message' => 'Weekly attendance summary has been generated.',
            'data' => $summary,
        ]);

        return response()->json(['message' => 'Weekly summary sent successfully']);
    }

    private function generateWeeklySummary($attendances)
    {
        $summary = [
            'total_doctors' => $attendances->pluck('doctor_id')->unique()->count(),
            'total_present' => $attendances->where('status', 'present')->count(),
            'total_absent' => $attendances->where('status', 'absent')->count(),
            'total_leave' => $attendances->where('status', 'leave')->count(),
            'total_late' => $attendances->where('late_minutes', '>', 0)->count(),
            'total_overtime_hours' => $attendances->sum('overtime_hours'),
        ];

        return $summary;
    }
}