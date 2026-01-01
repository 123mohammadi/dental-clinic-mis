<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Patient;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoansController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $patient_id = $request->get('patient_id');
        $status = $request->get('status');
        $perPage = $request->get('per_page', 15);

        $loans = Loan::with('patient')
            ->when($search, function($query) use ($search) {
                $query->where('reason', 'like', "%{$search}%")
                      ->orWhere('notes', 'like', "%{$search}%");
            })
            ->when($patient_id, function($query) use ($patient_id) {
                $query->where('patient_id', $patient_id);
            })
            ->when($status, function($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate($perPage);

        $patients = Patient::all();
        $statuses = ['active', 'completed'];

        return view('loans.index', compact('loans', 'patients', 'statuses', 'search', 'patient_id', 'status', 'perPage'));
    }

    public function create()
    {
        $patients = Patient::all();
        return view('loans.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'loan_amount' => 'required|numeric|min:0',
            'disbursement_date' => 'required|date',
            'reason' => 'nullable|string',
            'repayment_period' => 'nullable|string|max:255',
            'repayment_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $validated['status'] = 'active';
        $validated['remaining_amount'] = $validated['loan_amount'];

        $loan = Loan::create($validated);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => 'Loan',
            'model_id' => $loan->id,
            'old_values' => null,
            'new_values' => $validated,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('loans.index')->with('success', 'قرض په بریالیتوب سره ثبت شو!');
    }

    public function show(Loan $loan)
    {
        $loan->load('patient', 'installments');
        return view('loans.show', compact('loan'));
    }

    public function edit(Loan $loan)
    {
        $patients = Patient::all();
        return view('loans.edit', compact('loan', 'patients'));
    }

    public function update(Request $request, Loan $loan)
    {
        $oldValues = $loan->toArray();

        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'loan_amount' => 'required|numeric|min:0',
            'disbursement_date' => 'required|date',
            'reason' => 'nullable|string',
            'repayment_period' => 'nullable|string|max:255',
            'repayment_date' => 'nullable|date',
            'status' => 'required|in:active,completed',
            'remaining_amount' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $loan->update($validated);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => 'Loan',
            'model_id' => $loan->id,
            'old_values' => json_encode($oldValues),
            'new_values' => json_encode($validated),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('loans.index')->with('success', 'قرض تازه شو!');
    }

    public function destroy(Request $request, Loan $loan)
    {
        $oldValues = $loan->toArray();

        $loan->delete();

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => 'Loan',
            'model_id' => $loan->id,
            'old_values' => json_encode($oldValues),
            'new_values' => null,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('loans.index')->with('success', 'قرض لیرې شو!');
    }

    public function addInstallment(Request $request, Loan $loan)
    {
        $validated = $request->validate([
            'amount' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        // Get next installment number
        $nextNumber = $loan->installments()->max('installment_number') + 1;

        $installment = $loan->installments()->create([
            'installment_number' => $nextNumber,
            'amount' => $validated['amount'],
            'payment_date' => $validated['payment_date'],
            'status' => 'paid',
            'remaining_amount' => $loan->remaining_amount - $validated['amount'],
            'notes' => $validated['notes'],
        ]);

        // Update remaining amount
        $loan->decrement('remaining_amount', $validated['amount']);

        // Check if loan is completed
        if ($loan->remaining_amount <= 0) {
            $loan->update(['status' => 'completed']);
        }

        return redirect()->back()->with('success', 'قسط اضافه شو!');
    }
}