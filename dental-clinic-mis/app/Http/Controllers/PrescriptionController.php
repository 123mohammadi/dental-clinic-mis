<?php

namespace App\Http\Controllers;

use App\Models\Prescription;
use App\Models\Patient;
use App\Models\User;
use App\Models\Treatment;
use App\Http\Requests\StorePrescriptionRequest;
use App\Http\Requests\UpdatePrescriptionRequest;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Log;

class PrescriptionController extends Controller
{
    /**
     * Display a listing of prescriptions for a patient.
     */
    public function index(Request $request, Patient $patient)
    {
        $this->authorize('viewAny', Prescription::class);

        $prescriptions = $patient->prescriptions()
            ->with(['doctor', 'treatment'])
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('prescriptions.index', compact('patient', 'prescriptions'));
    }

    /**
     * Show the form for creating a new prescription.
     */
    public function create(Request $request, Patient $patient)
    {
        $doctors = User::where('role', 'doctor')->where('is_active', true)->get();

        $treatments = $patient->treatments()->orderBy('created_at', 'desc')->get();

        return view('prescriptions.create', compact('patient', 'doctors', 'treatments'));
    }

    /**
     * Store a newly created prescription in storage.
     */
    public function store(StorePrescriptionRequest $request, Patient $patient)
    {
        $data = $request->validated();
        $data['patient_id'] = $patient->id;
        $data['status'] = $data['status'] ?? 'active';

        // Generate unique prescription number
        $data['prescription_number'] = 'RX' . date('Y') . str_pad(Prescription::count() + 1, 4, '0', STR_PAD_LEFT);

        $prescription = Prescription::create($data);

        // Log audit
        Log::info('Prescription created', [
            'prescription_id' => $prescription->id,
            'patient_id' => $patient->id,
            'doctor_id' => Auth::id(),
        ]);

        return redirect()->route('patients.prescriptions.index', $patient)
            ->with('success', 'Prescription created successfully.');
    }

    /**
     * Display the specified prescription.
     */
    public function show(Patient $patient, Prescription $prescription)
    {
        $this->authorize('view', $prescription);

        $prescription->load(['doctor', 'treatment', 'patient']);

        return view('prescriptions.show', compact('patient', 'prescription'));
    }

    /**
     * Show the form for editing the specified prescription.
     */
    public function edit(Patient $patient, Prescription $prescription)
    {
        $this->authorize('update', $prescription);

        $doctors = User::where('role', 'doctor')->where('is_active', true)->get();

        $treatments = $patient->treatments()->orderBy('created_at', 'desc')->get();

        return view('prescriptions.edit', compact('patient', 'prescription', 'doctors', 'treatments'));
    }

    /**
     * Update the specified prescription in storage.
     */
    public function update(UpdatePrescriptionRequest $request, Patient $patient, Prescription $prescription)
    {
        $this->authorize('update', $prescription);

        $prescription->update($request->validated());

        // Log audit
        Log::info('Prescription updated', [
            'prescription_id' => $prescription->id,
            'patient_id' => $patient->id,
            'doctor_id' => Auth::id(),
        ]);

        return redirect()->route('patients.prescriptions.index', $patient)
            ->with('success', 'Prescription updated successfully.');
    }

    /**
     * Remove the specified prescription from storage.
     */
    public function destroy(Patient $patient, Prescription $prescription)
    {
        $this->authorize('delete', $prescription);

        $prescription->delete();

        // Log audit
        Log::info('Prescription deleted', [
            'prescription_id' => $prescription->id,
            'patient_id' => $patient->id,
            'doctor_id' => Auth::id(),
        ]);

        return redirect()->route('patients.prescriptions.index', $patient)
            ->with('success', 'Prescription deleted successfully.');
    }

    /**
     * Print the prescription as PDF.
     */
    public function print(Patient $patient, Prescription $prescription)
    {
        $this->authorize('view', $prescription);

        $prescription->load(['doctor', 'patient']);

        // Update status to printed
        $prescription->update(['status' => 'printed']);

        $pdf = Pdf::loadView('prescriptions.pdf', compact('prescription'));

        return $pdf->download('prescription_' . $prescription->id . '.pdf');
    }
}
