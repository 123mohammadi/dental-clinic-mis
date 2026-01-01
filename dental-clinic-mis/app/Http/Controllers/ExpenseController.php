<?php

namespace App\Http\Controllers;

use App\Models\Expense;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ExpenseController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $category = $request->get('category');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $status = $request->get('status');
        $perPage = $request->get('per_page', 15);

        $expenses = Expense::query()
            ->when($search, function($query) use ($search) {
                $query->where('description', 'like', "%{$search}%")
                      ->orWhere('paid_to', 'like', "%{$search}%");
            })
            ->when($category, function($query) use ($category) {
                $query->where('category', $category);
            })
            ->when($status, function($query) use ($status) {
                $query->where('status', $status);
            })
            ->when($startDate && $endDate, function($query) use ($startDate, $endDate) {
                $query->whereBetween('date', [$startDate, $endDate]);
            })
            ->latest('date')
            ->paginate($perPage);

        $categories = [
            'salaries', 'rent', 'electricity_water_gas', 'supplies_purchase',
            'material_purchase', 'maintenance_repair', 'lab_costs', 'medicine_purchase', 'transport',
            'marketing_advertising', 'internet_phone', 'cleaning', 'commission', 'tax', 'insurance', 'other'
        ];
        $statuses = ['pending', 'paid'];
        $totalExpenses = Expense::sum('amount');

        return view('expenses.index', compact('expenses', 'categories', 'statuses', 'search', 'category', 'startDate', 'endDate', 'status', 'perPage', 'totalExpenses'));
    }

    public function create()
    {
        return view('expenses.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'category' => 'required|string',
            'description' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'nullable|string',
            'paid_to' => 'required|string',
            'bill_number' => 'nullable|string',
            'approved_by' => 'nullable|string',
            'status' => 'required|in:pending,paid',
            'notes' => 'nullable|string',
            'documents' => 'nullable|array',
            'documents.*' => 'file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        // Handle file uploads
        $documents = [];
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $path = $file->store('expense-documents', 'public');
                $documents[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'uploaded_at' => now()->toDateTimeString(),
                ];
            }
        }
        $validated['documents'] = $documents;

        $expense = Expense::create($validated);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => 'Expense',
            'model_id' => $expense->id,
            'old_values' => null,
            'new_values' => $validated,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('expenses.index')->with('success', 'مصرف په بریالیتوب سره ثبت شو!');
    }

    public function show(Expense $expense)
    {
        return view('expenses.show', compact('expense'));
    }

    public function edit(Expense $expense)
    {
        return view('expenses.edit', compact('expense'));
    }

    public function update(Request $request, Expense $expense)
    {
        $oldValues = $expense->toArray();

        $validated = $request->validate([
            'date' => 'required|date',
            'category' => 'required|string',
            'description' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'nullable|string',
            'paid_to' => 'required|string',
            'bill_number' => 'nullable|string',
            'approved_by' => 'nullable|string',
            'status' => 'required|in:pending,paid',
            'notes' => 'nullable|string',
            'documents' => 'nullable|array',
            'documents.*' => 'file|mimes:jpg,jpeg,png,pdf|max:5120',
        ]);

        // Handle file uploads
        $documents = $expense->documents ?? [];
        if ($request->hasFile('documents')) {
            foreach ($request->file('documents') as $file) {
                $path = $file->store('expense-documents', 'public');
                $documents[] = [
                    'name' => $file->getClientOriginalName(),
                    'path' => $path,
                    'uploaded_at' => now()->toDateTimeString(),
                ];
            }
        }
        $validated['documents'] = $documents;

        $expense->update($validated);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => 'Expense',
            'model_id' => $expense->id,
            'old_values' => json_encode($oldValues),
            'new_values' => json_encode($validated),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('expenses.index')->with('success', 'د مصرف معلومات تازه شول!');
    }

    public function destroy(Request $request, Expense $expense)
    {
        $oldValues = $expense->toArray();

        $expense->delete();

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => 'Expense',
            'model_id' => $expense->id,
            'old_values' => json_encode($oldValues),
            'new_values' => null,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('expenses.index')->with('success', 'مصرف لیرې شو!');
    }
}