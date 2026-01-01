<?php

namespace App\Http\Controllers;

use App\Models\LabTest;
use App\Models\Patient;
use App\Models\User;
use App\Models\Treatment;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LabTestController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $patientId = $request->get('patient_id');
        $testType = $request->get('test_type');
        $perPage = $request->get('per_page', 15);

        $labTests = LabTest::query()
            ->when($search, function($query) use ($search) {
                $query->whereHas('patient', function($q) use ($search) {
                    $q->where('name', 'like', "%{$search}%")
                      ->orWhere('patient_id', 'like', "%{$search}%");
                })->orWhere('results', 'like', "%{$search}%");
            })
            ->when($patientId, function($query) use ($patientId) {
                $query->where('patient_id', $patientId);
            })
            ->when($testType, function($query) use ($testType) {
                $query->where('test_type', $testType);
            })
            ->with(['patient', 'doctor', 'treatment'])
            ->latest('test_date')
            ->paginate($perPage);

        $patients = Patient::select('id', 'name', 'patient_id')->get();
        $testTypes = ['x_ray', 'ct_scan', 'mri', 'opg', 'cephalometric', 'blood_test', 'biopsy'];

        return view('lab-tests.index', compact('labTests', 'patients', 'testTypes', 'search', 'patientId', 'testType', 'perPage'));
    }

    public function create()
    {
        $patients = Patient::select('id', 'name', 'patient_id')->get();
        $doctors = User::where('role', 'doctor')->select('id', 'name')->get();
        $treatments = Treatment::with(['patient', 'treatmentType'])->get();

        return view('lab-tests.create', compact('patients', 'doctors', 'treatments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:users,id',
            'treatment_id' => 'nullable|exists:treatments,id',
            'test_type' => 'required|string',
            'test_subtype' => 'nullable|string',
            'test_date' => 'required|date',
            'scan_location' => 'nullable|string',
            'results' => 'nullable|string',
            'report_details' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => 'file|mimes:jpg,jpeg,png,pdf|max:5120',
            'cost' => 'nullable|numeric|min:0',
            'technician_name' => 'nullable|string',
            'report_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        // Handle file uploads
        $images = [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('lab-test-images', 'public');
                $images[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'uploaded_at' => now()->toDateTimeString(),
                ];
            }
        }
        $validated['images'] = $images;

        $labTest = LabTest::create($validated);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => 'LabTest',
            'model_id' => $labTest->id,
            'old_values' => null,
            'new_values' => $validated,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('lab-tests.index')->with('success', 'لاب ټیسټ په بریالیتوب سره ثبت شو!');
    }

    public function show(LabTest $labTest)
    {
        $labTest->load(['patient', 'doctor', 'treatment']);
        return view('lab-tests.show', compact('labTest'));
    }

    public function edit(LabTest $labTest)
    {
        $patients = Patient::select('id', 'name', 'patient_id')->get();
        $doctors = User::where('role', 'doctor')->select('id', 'name')->get();
        $treatments = Treatment::with(['patient', 'treatmentType'])->get();

        return view('lab-tests.edit', compact('labTest', 'patients', 'doctors', 'treatments'));
    }

    public function update(Request $request, LabTest $labTest)
    {
        $oldValues = $labTest->toArray();

        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:users,id',
            'treatment_id' => 'nullable|exists:treatments,id',
            'test_type' => 'required|string',
            'test_subtype' => 'nullable|string',
            'test_date' => 'required|date',
            'scan_location' => 'nullable|string',
            'results' => 'nullable|string',
            'report_details' => 'nullable|string',
            'images' => 'nullable|array',
            'images.*' => 'file|mimes:jpg,jpeg,png,pdf|max:5120',
            'cost' => 'nullable|numeric|min:0',
            'technician_name' => 'nullable|string',
            'report_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        // Handle file uploads
        $images = $labTest->images ?? [];
        if ($request->hasFile('images')) {
            foreach ($request->file('images') as $file) {
                $path = $file->store('lab-test-images', 'public');
                $images[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'uploaded_at' => now()->toDateTimeString(),
                ];
            }
        }
        $validated['images'] = $images;

        $labTest->update($validated);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => 'LabTest',
            'model_id' => $labTest->id,
            'old_values' => json_encode($oldValues),
            'new_values' => json_encode($validated),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('lab-tests.index')->with('success', 'د لاب ټیسټ معلومات تازه شول!');
    }

    public function destroy(Request $request, LabTest $labTest)
    {
        $oldValues = $labTest->toArray();

        $labTest->delete();

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => 'LabTest',
            'model_id' => $labTest->id,
            'old_values' => json_encode($oldValues),
            'new_values' => null,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('lab-tests.index')->with('success', 'لاب ټیسټ لیرې شو!');
    }
}