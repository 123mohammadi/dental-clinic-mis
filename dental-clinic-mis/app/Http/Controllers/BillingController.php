<?php

namespace App\Http\Controllers;

use App\Models\Billing;
use App\Models\Payment;
use App\Models\Patient;
use App\Models\Treatment;
use App\Models\PatientLoyalty;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use PDF; // یا use Barryvdh\DomPDF\Facade\Pdf;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\InvoiceExport;

class BillingController extends Controller
{
    public function index(Request $request)
    {
        $query = Billing::with(['patient', 'treatment']);

        // Search functionality
        if ($request->has('search') && !empty($request->search)) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                  ->orWhereHas('patient', function ($patientQuery) use ($search) {
                      $patientQuery->where('name', 'like', "%{$search}%")
                                  ->orWhere('phone', 'like', "%{$search}%");
                  });
            });
        }

        // Status filter
        if ($request->has('status') && !empty($request->status)) {
            $query->where('status', $request->status);
        }

        // Date range filter
        if ($request->has('date_from') && !empty($request->date_from)) {
            $query->whereDate('invoice_date', '>=', $request->date_from);
        }

        if ($request->has('date_to') && !empty($request->date_to)) {
            $query->whereDate('invoice_date', '<=', $request->date_to);
        }

        // Role-based filtering
        if (Auth::user()->role === 'doctor') {
            $query->whereHas('treatment', function ($treatmentQuery) {
                $treatmentQuery->where('doctor_id', Auth::id());
            });
        }

        $billings = $query->latest()->paginate(15)->withQueryString();

        return view('billing.index', compact('billings'));
    }

    public function create(Request $request)
    {
        $patient_id = $request->query('patient_id');
        $patient = $patient_id ? Patient::findOrFail($patient_id) : null;
        $treatments = $patient ? Treatment::where('patient_id', $patient->id)
            ->whereDoesntHave('billing')
            ->get() : collect();

        return view('billing.create', compact('patient', 'treatments'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'required|exists:patients,id',
            'treatment_id' => 'nullable|exists:treatments,id',
            'invoice_date' => 'required|date',
            'due_date' => 'nullable|date|after_or_equal:invoice_date',
            'subtotal' => 'required|numeric|min:0',
            'discount' => 'nullable|numeric|min:0',
            'tax' => 'nullable|numeric|min:0',
            'notes' => 'nullable|string',
        ]);

        $total = $validated['subtotal'] - ($validated['discount'] ?? 0) + ($validated['tax'] ?? 0);

        $billing = Billing::create([
            'patient_id' => $validated['patient_id'],
            'treatment_id' => $validated['treatment_id'] ?? null,
            'invoice_number' => 'INV-' . strtoupper(uniqid()),
            'invoice_date' => $validated['invoice_date'],
            'due_date' => $validated['due_date'] ?? null,
            'subtotal' => $validated['subtotal'],
            'discount' => $validated['discount'] ?? 0,
            'tax' => $validated['tax'] ?? 0,
            'total' => $total,
            'status' => 'pending',
            'notes' => $validated['notes'] ?? null,
        ]);

        // که ټریټمنټ وي، billing_id یې اپډیټ کړئ
        if (isset($validated['treatment_id']) && $validated['treatment_id']) {
            Treatment::where('id', $validated['treatment_id'])->update(['billing_id' => $billing->id]);
        }

        // Audit log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => 'Billing',
            'model_id' => $billing->id,
            'new_values' => $billing->toJson(),
            'ip_address' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);

        return redirect()->route('billing.show', $billing)->with('success', 'انوایس په بریالیتوب سره جوړ شو!');
    }

    public function show(Billing $billing)
    {
        $billing->load(['patient', 'treatment', 'payments']);
        return view('billing.show', compact('billing'));
    }

    public function recordPayment(Request $request, Billing $billing)
    {
        $request->validate([
            'amount' => 'required|numeric|min:0.01',
            'method' => 'required|in:cash,card,bank_transfer',
            'payment_date' => 'required|date',
            'notes' => 'nullable|string',
        ]);

        $oldBillingStatus = $billing->status;

        $payment = Payment::create([
            'billing_id' => $billing->id,
            'amount' => $request->amount,
            'payment_method' => $request->method,
            'payment_date' => $request->payment_date,
            'notes' => $request->notes,
        ]);

        // اپډیټ status
        $paid = $billing->payments()->sum('amount');
        if ($paid >= $billing->total) {
            $billing->update(['status' => 'paid']);
        } elseif ($paid > 0) {
            $billing->update(['status' => 'partially_paid']);
        }

        // Add loyalty points for the payment
        $loyalty = PatientLoyalty::enrollPatient($billing->patient_id);
        $pointsToAdd = floor($request->amount / 100); // 1 point per 100 AFN
        if ($pointsToAdd > 0) {
            $loyalty->addPoints($pointsToAdd);
        }

        // Audit log for payment
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'payment_recorded',
            'model_type' => 'Payment',
            'model_id' => $payment->id,
            'new_values' => $payment->toJson(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Audit log for billing status change
        if ($billing->status !== $oldBillingStatus) {
            AuditLog::create([
                'user_id' => Auth::id(),
                'action' => 'status_updated',
                'model_type' => 'Billing',
                'model_id' => $billing->id,
                'old_values' => json_encode(['status' => $oldBillingStatus]),
                'new_values' => json_encode(['status' => $billing->status]),
                'ip_address' => $request->ip(),
                'user_agent' => $request->userAgent(),
            ]);
        }

        return back()->with('success', 'پیسې ریکارډ شوې!');
    }

    public function pdf(Billing $billing)
    {
        $billing->load(['patient', 'treatment', 'payments']);
        $pdf = Pdf::loadView('billing.pdf', compact('billing'));
        return $pdf->download('invoice-' . $billing->invoice_number . '.pdf');
    }

    public function excel(Billing $billing)
    {
        return Excel::download(new InvoiceExport($billing), 'invoice-' . $billing->invoice_number . '.xlsx');
    }
}