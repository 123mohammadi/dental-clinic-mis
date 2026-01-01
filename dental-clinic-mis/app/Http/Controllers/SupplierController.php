<?php

namespace App\Http\Controllers;

use App\Models\Supplier;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class SupplierController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $perPage = $request->get('per_page', 15);

        $suppliers = Supplier::query()
            ->when($search, function($query) use ($search) {
                $query->where('company_name', 'like', "%{$search}%")
                      ->orWhere('contact_person', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
            })
            ->when($status, function($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate($perPage);

        $statuses = ['active', 'inactive'];

        return view('suppliers.index', compact('suppliers', 'statuses', 'search', 'status', 'perPage'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string',
            'services_type' => 'nullable|string',
            'contract_details' => 'nullable|string',
            'payment_terms' => 'nullable|string',
            'bank_info' => 'nullable|string',
            'outstanding_balance' => 'nullable|numeric|min:0',
            'last_purchase_date' => 'nullable|date',
            'status' => 'required|in:active,inactive',
            'notes' => 'nullable|string',
        ]);

        $supplier = Supplier::create($validated);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => 'Supplier',
            'model_id' => $supplier->id,
            'old_values' => null,
            'new_values' => $validated,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('suppliers.index')->with('success', 'عرضه کوونکی په بریالیتوب سره ثبت شو!');
    }

    public function show(Supplier $supplier)
    {
        return view('suppliers.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(Request $request, Supplier $supplier)
    {
        $oldValues = $supplier->toArray();

        $validated = $request->validate([
            'company_name' => 'required|string|max:255',
            'contact_person' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:255',
            'address' => 'required|string',
            'services_type' => 'nullable|string',
            'contract_details' => 'nullable|string',
            'payment_terms' => 'nullable|string',
            'bank_info' => 'nullable|string',
            'outstanding_balance' => 'nullable|numeric|min:0',
            'last_purchase_date' => 'nullable|date',
            'status' => 'required|in:active,inactive',
            'notes' => 'nullable|string',
        ]);

        $supplier->update($validated);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => 'Supplier',
            'model_id' => $supplier->id,
            'old_values' => json_encode($oldValues),
            'new_values' => json_encode($validated),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('suppliers.index')->with('success', 'د عرضه کوونکي معلومات تازه شول!');
    }

    public function destroy(Request $request, Supplier $supplier)
    {
        $oldValues = $supplier->toArray();

        $supplier->delete();

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => 'Supplier',
            'model_id' => $supplier->id,
            'old_values' => json_encode($oldValues),
            'new_values' => null,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('suppliers.index')->with('success', 'عرضه کوونکی لیرې شو!');
    }
}