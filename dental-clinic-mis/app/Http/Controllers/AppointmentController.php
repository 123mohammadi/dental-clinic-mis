<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use App\Models\TreatmentType;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use App\Mail\AppointmentConfirmation;

class AppointmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Appointment::with(['patient', 'doctor', 'treatmentType']);

        // Temporarily removed role-based filtering to show all appointments
        // if (Auth::user()->role === 'patient') {
        //     $query->where('patient_id', Auth::id());
        // } elseif (Auth::user()->role === 'doctor') {
        //     $query->where('doctor_id', Auth::id());
        // }

        // Filter by doctor
        if ($request->has('doctor_id') && $request->doctor_id) {
            $query->where('doctor_id', $request->doctor_id);
        }

        $appointments = $query->latest()->paginate(15);

        $events = Appointment::with(['patient', 'doctor'])->get()->map(function ($app) {
            $color = match($app->appointment_type) {
                'initial_examination' => '#10B981', // green
                'treatment' => '#8B5CF6', // purple
                'follow_up' => '#3B82F6', // blue
                'emergency' => '#EF4444', // red
                default => '#6B7280' // gray
            };

            if ($app->status === 'canceled') {
                $color = '#F59E0B'; // yellow
            }

            return [
                'title' => ($app->patient ? $app->patient->name : 'Unknown Patient') . ' - ' . ($app->doctor ? $app->doctor->name : 'Unknown Doctor') . ' (' . ucfirst(str_replace('_', ' ', $app->appointment_type)) . ')',
                'start' => $app->appointment_date . 'T' . $app->start_time,
                'end' => $app->appointment_date . 'T' . $app->end_time,
                'url' => route('appointments.show', $app),
                'color' => $color
            ];
        });

        $doctors = User::where('role', 'doctor')->get();

        return view('appointments.index', compact('appointments', 'events', 'doctors'));
    }

    public function create()
    {
        $patients = Auth::user()->role === 'patient' ? collect([Auth::user()]) : Patient::all();
        $doctors = User::where('role', 'doctor')->get();
        $treatmentTypes = TreatmentType::all();
        return view('appointments.create', compact('patients', 'doctors', 'treatmentTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id'  => 'required|exists:users,id',
            'date'       => 'required|date|after_or_equal:today',
            'start_time' => 'required|date_format:H:i',
            'end_time'   => 'required|date_format:H:i|after:start_time',
            'treatment_type_id' => 'nullable|exists:treatment_types,id',
            'appointment_type' => 'required|in:initial_examination,treatment,follow_up,emergency',
            'notes'      => 'nullable|string',
        ]);

        // Check for time overlap
        $conflict = Appointment::where('doctor_id', $request->doctor_id)
            ->where('appointment_date', $request->date)
            ->where('status', '!=', 'canceled')
            ->where(function ($query) use ($request) {
                $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                      ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                      ->orWhere(function ($q) use ($request) {
                          $q->where('start_time', '<=', $request->start_time)
                            ->where('end_time', '>=', $request->end_time);
                      });
            })
            ->exists();

        if ($conflict) {
            return back()->withErrors(['start_time' => 'دا وخت د ډاکټر لپاره قبلاً بک شوی دی!'])->withInput();
        }

        $appointment = Appointment::create([
            'patient_id'       => $request->patient_id,
            'doctor_id'        => $request->doctor_id,
            'appointment_date' => $request->date,
            'start_time'       => $request->start_time,
            'end_time'         => $request->end_time,
            'treatment_type_id' => $request->treatment_type_id,
            'appointment_type' => $request->appointment_type,
            'notes'            => $request->notes,
            'status'           => 'scheduled',
        ]);

        // Audit log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => 'Appointment',
            'model_id' => $appointment->id,
            'new_values' => $appointment->toJson(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Send notification
        try {
            Mail::to($appointment->patient->email)->send(new AppointmentConfirmation($appointment));
        } catch (\Exception $e) {
            // Log error but don't fail
        }

        return redirect()->route('appointments.index')->with('success', 'اپواینټمنټ په بریالیتوب سره بک شو!');
    }

    public function show(Appointment $appointment)
    {
        // Temporarily removed role check to allow viewing all appointments
        // if (Auth::user()->role === 'patient' && $appointment->patient_id !== Auth::id()) {
        //     abort(403);
        // }
        // if (Auth::user()->role === 'doctor' && $appointment->doctor_id !== Auth::id()) {
        //     abort(403);
        // }

        $appointment->load(['patient', 'doctor', 'treatmentType']);

        return view('appointments.show', compact('appointment'));
    }

    public function edit(Appointment $appointment)
    {
        // Temporarily removed role check
        // if (Auth::user()->role === 'patient' && $appointment->patient_id !== Auth::id()) {
        //     abort(403);
        // }
        // if (Auth::user()->role === 'doctor' && $appointment->doctor_id !== Auth::id()) {
        //     abort(403);
        // }

        $patients = Auth::user()->role === 'patient' ? collect([Auth::user()]) : Patient::all();
        $doctors = User::where('role', 'doctor')->get();
        $treatmentTypes = TreatmentType::all();
        return view('appointments.edit', compact('appointment', 'patients', 'doctors', 'treatmentTypes'));
    }

    public function update(Request $request, Appointment $appointment)
    {
        // Role check
        if (Auth::user()->role === 'patient' && $appointment->patient_id !== Auth::id()) {
            abort(403);
        }
        if (Auth::user()->role === 'doctor' && $appointment->doctor_id !== Auth::id()) {
            abort(403);
        }

        $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id'  => 'required|exists:users,id',
            'date'       => 'required|date',
            'start_time' => 'required|date_format:H:i',
            'end_time'   => 'required|date_format:H:i|after:start_time',
            'treatment_type_id' => 'nullable|exists:treatment_types,id',
            'appointment_type' => 'required|in:initial_examination,treatment,follow_up,emergency',
            'notes'      => 'nullable|string',
            'status'     => 'required|in:scheduled,completed,canceled,no_show',
            'cancel_reason' => 'nullable|string|required_if:status,canceled',
        ]);

        $oldValues = $appointment->toJson();

        // Check for time overlap if rescheduling
        if ($request->date !== $appointment->appointment_date ||
            $request->start_time !== $appointment->start_time ||
            $request->end_time !== $appointment->end_time ||
            $request->doctor_id != $appointment->doctor_id) {

            $conflict = Appointment::where('doctor_id', $request->doctor_id)
                ->where('appointment_date', $request->date)
                ->where('status', '!=', 'canceled')
                ->where('id', '!=', $appointment->id)
                ->where(function ($query) use ($request) {
                    $query->whereBetween('start_time', [$request->start_time, $request->end_time])
                          ->orWhereBetween('end_time', [$request->start_time, $request->end_time])
                          ->orWhere(function ($q) use ($request) {
                              $q->where('start_time', '<=', $request->start_time)
                                ->where('end_time', '>=', $request->end_time);
                          });
                })
                ->exists();

            if ($conflict) {
                return back()->withErrors(['start_time' => 'دا وخت د ډاکټر لپاره قبلاً بک شوی دی!'])->withInput();
            }
        }

        $appointment->update([
            'patient_id'       => $request->patient_id,
            'doctor_id'        => $request->doctor_id,
            'appointment_date' => $request->date,
            'start_time'       => $request->start_time,
            'end_time'         => $request->end_time,
            'treatment_type_id' => $request->treatment_type_id,
            'appointment_type' => $request->appointment_type,
            'notes'            => $request->notes,
            'status'           => $request->status,
            'cancel_reason'    => $request->status === 'canceled' ? $request->cancel_reason : null,
        ]);

        // Audit log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => 'Appointment',
            'model_id' => $appointment->id,
            'old_values' => $oldValues,
            'new_values' => $appointment->toJson(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('appointments.index')->with('success', 'اپواینټمنټ تازه شو!');
    }

    public function destroy(Appointment $appointment)
    {
        // Role check
        if (Auth::user()->role === 'patient' && $appointment->patient_id !== Auth::id()) {
            abort(403);
        }
        if (Auth::user()->role === 'doctor' && $appointment->doctor_id !== Auth::id()) {
            abort(403);
        }

        $oldValues = $appointment->toJson();

        $appointment->update(['status' => 'canceled']);

        // Audit log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'cancelled',
            'model_type' => 'Appointment',
            'model_id' => $appointment->id,
            'old_values' => $oldValues,
            'new_values' => $appointment->toJson(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect()->route('appointments.index')->with('success', 'اپواینټمنټ لغوه شو!');
    }

    public function markCompleted(Appointment $appointment)
    {
        if (Auth::user()->role === 'doctor' && $appointment->doctor_id !== Auth::id()) {
            abort(403);
        }

        $oldValues = $appointment->toJson();

        $appointment->update(['status' => 'completed']);

        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'completed',
            'model_type' => 'Appointment',
            'model_id' => $appointment->id,
            'old_values' => $oldValues,
            'new_values' => $appointment->toJson(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect()->back()->with('success', 'اپواینټمنټ بشپړ شو!');
    }
}