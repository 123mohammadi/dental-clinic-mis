<?php

namespace App\Http\Controllers;

use App\Models\Examination;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\User;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExaminationController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $patientId = $request->get('patient_id');
        $doctorId = $request->get('doctor_id');
        $perPage = $request->get('per_page', 15);

        $examinations = Examination::query()
            ->when($search, function($query) use ($search) {
                $query->whereHas('patient', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('patient_id', 'like', "%{$search}%");
                })->orWhere('diagnosis', 'like', "%{$search}%");
            })
            ->when($patientId, function($query) use ($patientId) {
                $query->where('patient_id', $patientId);
            })
            ->when($doctorId, function($query) use ($doctorId) {
                $query->where('doctor_id', $doctorId);
            })
            ->with(['patient', 'doctor', 'appointment'])
            ->latest('examination_date')
            ->paginate($perPage);

        $patients = Patient::select('id', 'name', 'patient_id')->get();
        $doctors = User::where('role', 'doctor')->select('id', 'name')->get();

        return view('examinations.index', compact('examinations', 'patients', 'doctors', 'search', 'patientId', 'doctorId', 'perPage'));
    }

    public function create(Request $request)
    {
        $patients = Patient::select('id', 'name', 'patient_id')->get();
        $doctors = User::where('role', 'doctor')->select('id', 'name')->get();
        $appointments = collect();

        if ($request->has('patient_id')) {
            $appointments = Appointment::where('patient_id', $request->patient_id)
                ->where('status', 'confirmed')
                ->with('doctor')
                ->get();
        }

        return view('examinations.create', compact('patients', 'doctors', 'appointments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'doctor_id' => 'required|exists:users,id',
            'examination_date' => 'required|date',
            'chief_complaint' => 'required|string',
            'complaint_duration_days' => 'nullable|integer|min:0',
            'dental_chart' => 'nullable|array',
            'dental_chart.*.tooth_number' => 'required_with:dental_chart|integer|min:1|max:32',
            'dental_chart.*.status' => 'required_with:dental_chart|in:healthy,caries,filled,missing,extracted',
            'intraoral_examination' => 'nullable|string',
            'extraoral_examination' => 'nullable|string',
            'blood_pressure_systolic' => 'nullable|numeric|min:0|max:300',
            'blood_pressure_diastolic' => 'nullable|numeric|min:0|max:200',
            'body_temperature' => 'nullable|numeric|min:30|max:45',
            'pulse_rate' => 'nullable|integer|min:0|max:200',
            'diagnosis' => 'required|string',
            'treatment_plan' => 'nullable|string',
            'notes' => 'nullable|string',
            'next_appointment_date' => 'nullable|date|after:today',
        ]);

        $examination = Examination::create($validated);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => 'Examination',
            'model_id' => $examination->id,
            'old_values' => null,
            'new_values' => $validated,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('examinations.index')->with('success', 'معاینه په بریالیتوب سره ثبت شوه!');
    }

    public function show(Examination $examination)
    {
        $examination->load(['patient', 'doctor', 'appointment']);
        return view('examinations.show', compact('examination'));
    }

    public function edit(Examination $examination)
    {
        $patients = Patient::select('id', 'name', 'patient_id')->get();
        $doctors = User::where('role', 'doctor')->select('id', 'name')->get();
        $appointments = Appointment::where('patient_id', $examination->patient_id)
            ->where('status', 'confirmed')
            ->with('doctor')
            ->get();

        return view('examinations.edit', compact('examination', 'patients', 'doctors', 'appointments'));
    }

    public function update(Request $request, Examination $examination)
    {
        $oldValues = $examination->toArray();

        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'appointment_id' => 'nullable|exists:appointments,id',
            'doctor_id' => 'required|exists:users,id',
            'examination_date' => 'required|date',
            'chief_complaint' => 'required|string',
            'complaint_duration_days' => 'nullable|integer|min:0',
            'dental_chart' => 'nullable|array',
            'dental_chart.*.tooth_number' => 'required_with:dental_chart|integer|min:1|max:32',
            'dental_chart.*.status' => 'required_with:dental_chart|in:healthy,caries,filled,missing,extracted',
            'intraoral_examination' => 'nullable|string',
            'extraoral_examination' => 'nullable|string',
            'blood_pressure_systolic' => 'nullable|numeric|min:0|max:300',
            'blood_pressure_diastolic' => 'nullable|numeric|min:0|max:200',
            'body_temperature' => 'nullable|numeric|min:30|max:45',
            'pulse_rate' => 'nullable|integer|min:0|max:200',
            'diagnosis' => 'required|string',
            'treatment_plan' => 'nullable|string',
            'notes' => 'nullable|string',
            'next_appointment_date' => 'nullable|date',
        ]);

        $examination->update($validated);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => 'Examination',
            'model_id' => $examination->id,
            'old_values' => json_encode($oldValues),
            'new_values' => json_encode($validated),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('examinations.index')->with('success', 'د معاینې معلومات تازه شول!');
    }

    public function destroy(Request $request, Examination $examination)
    {
        $oldValues = $examination->toArray();

        $examination->delete();

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => 'Examination',
            'model_id' => $examination->id,
            'old_values' => json_encode($oldValues),
            'new_values' => null,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('examinations.index')->with('success', 'معاینه لیرې شوه!');
    }
}