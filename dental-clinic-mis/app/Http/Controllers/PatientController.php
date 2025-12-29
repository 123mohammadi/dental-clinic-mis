<?php

namespace App\Http\Controllers;

use App\Http\Requests\StorePatientRequest;
use App\Http\Requests\UpdatePatientRequest;
use App\Models\Patient;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Auth;
use SimpleSoftwareIO\QrCode\Facades\QrCode;
use App\Models\Notification;

class PatientController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $gender = $request->get('gender');
        $status = $request->get('status');
        $perPage = $request->get('per_page', 15);

        $patients = Patient::query()
            ->when($search, function($query) use ($search) {
                $query->search($search);
            })
            ->when($gender, function($query) use ($gender) {
                $query->filterByGender($gender);
            })
            ->when($status, function($query) use ($status) {
                $query->filterByStatus($status);
            })
            ->with(['appointments' => function($q) {
                $q->latest()->limit(1);
            }, 'billings' => function($q) {
                $q->latest()->limit(1);
            }])
            ->latest()
            ->paginate($perPage);

        return view('patients.index', compact('patients', 'search', 'gender', 'status', 'perPage'));
    }

    public function create()
    {
        // ستاسو کوډ سم دی
        return view('patients.create');
    }

    public function store(StorePatientRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('profile_photo')) {
            $validated['profile_photo'] = $request->file('profile_photo')->store('patients', 'public');
        }

        // Handle dental photos upload
        $dentalPhotos = [];
        if ($request->hasFile('dental_photos')) {
            foreach ($request->file('dental_photos') as $file) {
                $path = $file->store('patient_dental_photos', 'public');
                $dentalPhotos[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'uploaded_at' => now()->toDateTimeString(),
                    'size' => $file->getSize(),
                ];
            }
        }
        $validated['dental_photos'] = $dentalPhotos;

        // Handle X-ray records upload
        $xrayRecords = [];
        if ($request->hasFile('xray_records')) {
            foreach ($request->file('xray_records') as $file) {
                $path = $file->store('patient_xray_records', 'public');
                $xrayRecords[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'uploaded_at' => now()->toDateTimeString(),
                    'size' => $file->getSize(),
                    'type' => $file->getMimeType(),
                ];
            }
        }
        $validated['xray_records'] = $xrayRecords;

        // Handle document uploads
        // $documents = [];
        // if ($request->hasFile('documents')) {
        //     foreach ($request->file('documents') as $file) {
        //         $path = $file->store('patient_documents', 'public');
        //         $documents[] = [
        //             'name' => $file->getClientOriginalName(),
        //             'path' => $path,
        //             'uploaded_at' => now()->toDateTimeString(),
        //         ];
        //     }
        // }
        // $validated['documents'] = $documents;

        $patient = Patient::create($validated);

        // Generate patient ID
        $patientId = $patient->generatePatientId();
        $patient->update(['patient_id' => $patientId]);

        // Generate QR Code
        $qrCodePath = 'qrcodes/' . $patientId . '.svg';
        $fullPath = storage_path('app/public/' . $qrCodePath);
        $directory = dirname($fullPath);
        if (!is_dir($directory)) {
            mkdir($directory, 0755, true);
        }
        QrCode::size(200)->format('svg')->generate($patientId, $fullPath);
        $patient->update(['qr_code' => $qrCodePath]);

        // Create notification for patient creation
        Notification::create([
            'user_id' => Auth::id(),
            'title' => 'نوی مریض اضافه شو',
            'message' => "مریض {$patient->name} (ID: {$patient->patient_id}) په سیسټم کی اضافه شو.",
            'type' => 'patient_created',
            'data' => [
                'patient_id' => $patient->id,
                'patient_name' => $patient->name,
                'patient_patient_id' => $patient->patient_id,
                'created_by' => Auth::user()->name
            ],
            'read' => false,
        ]);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => 'Patient',
            'model_id' => $patient->id,
            'old_values' => null,
            'new_values' => $validated,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('patients.index')->with('success', 'مریض په بریالیتوب سره اضافه شو!');
    }

    public function show(Patient $patient)
    {
        $this->authorize('view', $patient);
        // ستاسو کوډ سم دی
        $patient->load(['appointments', 'treatments', 'billings', 'prescriptions' => function($q) {
            $q->latest()->limit(3);
        }, 'healthMessages', 'reviews']);
        return view('patients.show', compact('patient'));
    }

    public function edit(Patient $patient)
    {
        $this->authorize('update', $patient);
        // ستاسو کوډ سم دی
        return view('patients.edit', compact('patient'));
    }

    public function update(UpdatePatientRequest $request, Patient $patient)
    {
        $oldValues = $patient->toArray();
        $validated = $request->validated();

        if ($request->hasFile('profile_photo')) {
            if ($patient->profile_photo) {
                Storage::disk('public')->delete($patient->profile_photo);
            }
            $validated['profile_photo'] = $request->file('profile_photo')->store('patients', 'public');
        }

        // Handle document uploads
        // $documents = $patient->documents ?? [];
        // if ($request->hasFile('documents')) {
        //     foreach ($request->file('documents') as $file) {
        //         $path = $file->store('patient_documents', 'public');
        //         $documents[] = [
        //             'name' => $file->getClientOriginalName(),
        //             'path' => $path,
        //             'uploaded_at' => now()->toDateTimeString(),
        //         ];
        //     }
        // }
        // $validated['documents'] = $documents;

        $patient->update($validated);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => 'Patient',
            'model_id' => $patient->id,
            'old_values' => json_encode($oldValues),
            'new_values' => json_encode($validated),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('patients.index')->with('success', 'د مریض معلومات تازه شول!');
    }

    public function destroy(Request $request, Patient $patient)
    {
        $oldValues = $patient->toArray();

        if ($patient->profile_photo) {
            Storage::disk('public')->delete($patient->profile_photo);
        }

        // Hard delete the patient
        $patient->delete();

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => 'Patient',
            'model_id' => $patient->id,
            'old_values' => json_encode($oldValues),
            'new_values' => null,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('patients.index')->with('success', 'مریض لیرې شو!');
    }
}