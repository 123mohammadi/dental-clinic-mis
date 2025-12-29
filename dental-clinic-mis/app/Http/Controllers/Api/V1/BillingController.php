<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\Billing;
use App\Http\Resources\BillingResource;
use Illuminate\Http\Request;

class BillingController extends Controller
{
    public function index(Request $request)
    {
        $query = Billing::with(['patient', 'treatments']);

        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $billings = $query->paginate(15);

        return BillingResource::collection($billings);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'treatment_ids' => 'required|array',
            'treatment_ids.*' => 'exists:treatments,id',
            'total_amount' => 'required|numeric',
            'discount' => 'nullable|numeric',
            'tax' => 'nullable|numeric',
            'notes' => 'nullable|string',
        ]);

        $billing = Billing::create($validated);

        return new BillingResource($billing);
    }

    public function show(Billing $billing)
    {
        return new BillingResource($billing->load(['patient', 'treatments']));
    }

    public function update(Request $request, Billing $billing)
    {
        $validated = $request->validate([
            'total_amount' => 'sometimes|numeric',
            'discount' => 'nullable|numeric',
            'tax' => 'nullable|numeric',
            'status' => 'sometimes|in:pending,paid,overdue',
            'notes' => 'nullable|string',
        ]);

        $billing->update($validated);

        return new BillingResource($billing);
    }

    public function destroy(Billing $billing)
    {
        $billing->delete();

        return response()->json(['message' => 'Billing deleted successfully']);
    }

    public function recordPayment(Request $request, Billing $billing)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric',
            'method' => 'required|string',
            'notes' => 'nullable|string',
        ]);

        $payment = $billing->payments()->create($validated);

        return response()->json($payment);
    }
}