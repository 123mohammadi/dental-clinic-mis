<?php

namespace App\Http\Controllers;

use App\Models\Treatment;
use App\Models\Patient;
use App\Models\TreatmentType;
use App\Models\Appointment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon; // دا اضافه کړئ

class TreatmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Treatment::with(['patient', 'treatmentType', 'doctor']);

        // Role-based filtering
        if (auth()->user()->role === 'doctor') {
            $query->where('doctor_id', auth()->id());
        }

        // Search functionality
        if ($request->has('search') && $request->search) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->whereHas('patient', function ($patientQuery) use ($search) {
                    $patientQuery->where('name', 'like', "%{$search}%")
                               ->orWhere('phone', 'like', "%{$search}%");
                })
                ->orWhere('notes', 'like', "%{$search}%")
                ->orWhere('medications', 'like', "%{$search}%");
            });
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter by procedure type
        if ($request->has('procedure_type') && $request->procedure_type) {
            $query->where('procedure_type', $request->procedure_type);
        }

        // Filter by date range
        if ($request->has('date_from') && $request->date_from) {
            $query->where('treatment_date', '>=', $request->date_from);
        }
        if ($request->has('date_to') && $request->date_to) {
            $query->where('treatment_date', '<=', $request->date_to);
        }

        $treatments = $query->latest()->paginate(15);

        return view('treatments.index', compact('treatments'));
    }

    public function create($patient)
    {
        $patient = Patient::findOrFail($patient);
        $treatmentTypes = TreatmentType::all();
        Log::info('TreatmentTypes count: ' . $treatmentTypes->count());
        $appointments = Appointment::where('patient_id', $patient->id)->get();

        return view('treatments.create', compact('patient', 'treatmentTypes', 'appointments'));
    }

    public function store(Request $request, $patient)
    {
        $request->validate([
            'appointment_id' => 'nullable|exists:appointments,id',
            'treatment_type_id' => 'required|exists:treatment_types,id',
            'procedure_type' => 'required|in:cleaning,filling,extraction,root_canal,orthodontics,custom',
            'notes' => 'nullable|string',
            'medications' => 'nullable|string',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'follow_up_date' => 'nullable|date|after:today',
            'cost' => 'nullable|numeric|min:0',
            'status' => 'required|in:started,ongoing,completed',
        ]);

        $data = $request->all();
        $data['patient_id'] = $patient;
        $data['doctor_id'] = auth()->id();
        $data['treatment_date'] = Carbon::today();

        // Map status values to match database enum
        if (isset($data['status'])) {
            if ($data['status'] === 'pending') {
                $data['status'] = 'started';
            } elseif ($data['status'] === 'follow_up') {
                $data['status'] = 'completed';
            }
        }

        // Handle file uploads securely
        if ($request->hasFile('images')) {
            $paths = [];
            foreach ($request->file('images') as $image) {
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('treatments', $filename, 'public');
                $paths[] = $path;
            }
            $data['images'] = $paths;
        } else {
            $data['images'] = [];
        }

        $treatment = Treatment::create($data);

        // Audit log
        \App\Models\AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'created',
            'model_type' => 'Treatment',
            'model_id' => $treatment->id,
            'new_values' => $treatment->toJson(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('patients.show', $patient)
            ->with('success', 'ټریټمنټ په بریالیتوب سره اضافه شو!');
    }

    public function show($treatmentId)
    {
        $treatment = Treatment::find($treatmentId);
        if (!$treatment) {
            abort(404, 'Treatment not found.');
        }

        $patient = Patient::find($treatment->patient_id);
        if (!$patient) {
            abort(404, 'Patient not found for this treatment.');
        }

        $treatment->patient = $patient;

        return view('treatments.show', compact('treatment'));
    }

    public function edit($treatmentId)
    {
        $treatment = Treatment::find($treatmentId);
        if (!$treatment) {
            abort(404, 'Treatment not found.');
        }

        $patient = Patient::find($treatment->patient_id);
        if (!$patient) {
            abort(404, 'Patient not found for this treatment.');
        }

        $treatment->patient = $patient;
        $treatmentTypes = TreatmentType::all();
        $appointments = Appointment::where('patient_id', $patient->id)->get();

        return view('treatments.edit', compact('treatment', 'patient', 'treatmentTypes', 'appointments'));
    }

    public function update(Request $request, $treatmentId)
    {
        $treatment = Treatment::find($treatmentId);
        if (!$treatment) {
            abort(404, 'Treatment not found.');
        }

        // Role check
        if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'doctor') {
            abort(403);
        }

        $request->validate([
            'treatment_type_id' => 'required|exists:treatment_types,id',
            'procedure_type' => 'required|in:cleaning,filling,extraction,root_canal,orthodontics,custom',
            'notes' => 'nullable|string',
            'medications' => 'nullable|string',
            'images.*' => 'image|mimes:jpeg,png,jpg,gif|max:2048',
            'follow_up_date' => 'nullable|date|after:today',
            'cost' => 'nullable|numeric|min:0',
            'status' => 'required|in:started,ongoing,completed',
        ]);

        $oldValues = $treatment->toJson();

        $data = $request->all();
        $data['doctor_id'] = auth()->id();

        if ($request->hasFile('images')) {
            if (!empty($treatment->images)) {
                foreach ($treatment->images as $path) {
                    Storage::disk('public')->delete($path);
                }
            }

            $paths = [];
            foreach ($request->file('images') as $image) {
                $filename = time() . '_' . uniqid() . '.' . $image->getClientOriginalExtension();
                $path = $image->storeAs('treatments', $filename, 'public');
                $paths[] = $path;
            }
            $data['images'] = $paths;
        }

        $treatment->update($data);

        // Audit log
        \App\Models\AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'updated',
            'model_type' => 'Treatment',
            'model_id' => $treatment->id,
            'old_values' => $oldValues,
            'new_values' => $treatment->toJson(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->route('patients.show', $treatment->patient_id)
            ->with('success', 'ټریټمنټ تازه شو!');
    }

    public function destroy($treatmentId)
    {
        $treatment = Treatment::find($treatmentId);
        if (!$treatment) {
            abort(404, 'Treatment not found.');
        }

        // Role check
        if (auth()->user()->role !== 'admin' && auth()->user()->role !== 'doctor') {
            abort(403);
        }

        $oldValues = $treatment->toJson();

        if (!empty($treatment->images)) {
            foreach ($treatment->images as $path) {
                Storage::disk('public')->delete($path);
            }
        }

        $treatment->delete();

        // Audit log
        \App\Models\AuditLog::create([
            'user_id' => auth()->id(),
            'action' => 'deleted',
            'model_type' => 'Treatment',
            'model_id' => $treatment->id,
            'old_values' => $oldValues,
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return back()->with('success', 'ټریټمنټ ډیلیټ شو!');
    }

    public function timeline($patient)
    {
        $patient = \App\Models\Patient::findOrFail($patient);
        $treatments = Treatment::where('patient_id', $patient->id)
            ->with(['doctor', 'treatmentType'])
            ->orderBy('treatment_date', 'desc')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('treatments.timeline', compact('patient', 'treatments'));
    }

    public function exportPdf($patient)
    {
        $patient = \App\Models\Patient::findOrFail($patient);
        $treatments = Treatment::where('patient_id', $patient->id)
            ->with(['doctor', 'treatmentType'])
            ->orderBy('treatment_date', 'desc')
            ->get();

        // Use PDF library to generate PDF
        // For now, return view that can be printed
        return view('treatments.export_pdf', compact('patient', 'treatments'));
    }

    public function followUpReminders()
    {
        $reminders = Treatment::whereNotNull('follow_up_date')
            ->where('follow_up_date', '>=', now())
            ->where('follow_up_date', '<=', now()->addDays(7))
            ->with(['patient', 'doctor'])
            ->orderBy('follow_up_date')
            ->get();

        return view('treatments.follow_up_reminders', compact('reminders'));
    }
}