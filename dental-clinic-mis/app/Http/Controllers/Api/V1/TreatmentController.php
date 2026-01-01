<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Treatment;
use App\Models\Patient;
use App\Http\Resources\TreatmentResource;
use Illuminate\Http\Request;

class TreatmentController extends Controller
{
    public function index(Request $request)
    {
        $query = Treatment::with(['patient', 'doctor', 'treatmentType']);

        if ($request->has('patient_id')) {
            $query->where('patient_id', $request->patient_id);
        }

        $treatments = $query->paginate(15);

        return TreatmentResource::collection($treatments);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:users,id',
            'treatment_type_id' => 'required|exists:treatment_types,id',
            'treatment_date' => 'required|date',
            'description' => 'required|string',
            'cost' => 'required|numeric',
            'notes' => 'nullable|string',
        ]);

        $treatment = Treatment::create($validated);

        return new TreatmentResource($treatment);
    }

    public function show($treatmentId)
    {
        $treatment = Treatment::find($treatmentId);
        if (!$treatment) {
            return response()->json(['message' => 'Treatment not found'], 404);
        }

        return new TreatmentResource($treatment->load(['patient', 'doctor', 'treatmentType', 'prescription']));
    }

    public function update(Request $request, $treatmentId)
    {
        $treatment = Treatment::find($treatmentId);
        if (!$treatment) {
            return response()->json(['message' => 'Treatment not found'], 404);
        }

        $validated = $request->validate([
            'treatment_type_id' => 'sometimes|exists:treatment_types,id',
            'treatment_date' => 'sometimes|date',
            'description' => 'sometimes|string',
            'cost' => 'sometimes|numeric',
            'notes' => 'nullable|string',
        ]);

        $treatment->update($validated);

        return new TreatmentResource($treatment);
    }

    public function destroy($treatmentId)
    {
        $treatment = Treatment::find($treatmentId);
        if (!$treatment) {
            return response()->json(['message' => 'Treatment not found'], 404);
        }

        $treatment->delete();

        return response()->json(['message' => 'Treatment deleted successfully']);
    }

    public function patientTreatments(Patient $patient)
    {
        $treatments = $patient->treatments()->with(['doctor', 'treatmentType'])->get();

        return TreatmentResource::collection($treatments);
    }

    public function addPrescription(Request $request, $treatmentId)
    {
        $treatment = Treatment::find($treatmentId);
        if (!$treatment) {
            return response()->json(['message' => 'Treatment not found'], 404);
        }

        $validated = $request->validate([
            'medication' => 'required|string',
            'dosage' => 'required|string',
            'instructions' => 'required|string',
        ]);

        $prescription = $treatment->prescription()->create($validated);

        return response()->json($prescription);
    }
}