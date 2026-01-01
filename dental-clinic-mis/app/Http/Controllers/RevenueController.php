<?php

namespace App\Http\Controllers;

use App\Models\Revenue;
use App\Models\Patient;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RevenueController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $source = $request->get('source');
        $startDate = $request->get('start_date');
        $endDate = $request->get('end_date');
        $perPage = $request->get('per_page', 15);

        $revenues = Revenue::query()
            ->when($search, function($query) use ($search) {
                $query->where('description', 'like', "%{$search}%")
                      ->orWhereHas('patient', function($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%");
                      });
            })
            ->when($source, function($query) use ($source) {
                $query->where('source', $source);
            })
            ->when($startDate && $endDate, function($query) use ($startDate, $endDate) {
                $query->whereBetween('date', [$startDate, $endDate]);
            })
            ->with('patient')
            ->latest('date')
            ->paginate($perPage);

        $sources = ['patient_treatment', 'lab_services', 'medicine_sales', 'other'];
        $totalRevenue = Revenue::sum('amount');

        return view('revenues.index', compact('revenues', 'sources', 'search', 'source', 'startDate', 'endDate', 'perPage', 'totalRevenue'));
    }

    public function create()
    {
        $patients = Patient::select('id', 'name', 'patient_id')->get();
        return view('revenues.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'date' => 'required|date',
            'source' => 'required|string',
            'patient_id' => 'nullable|exists:patients,id',
            'description' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'nullable|string',
            'reference_number' => 'nullable|string',
            'receipt_number' => 'nullable|string',
            'category' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $validated['received_by'] = Auth::user()->name;

        $revenue = Revenue::create($validated);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => 'Revenue',
            'model_id' => $revenue->id,
            'old_values' => null,
            'new_values' => $validated,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('revenues.index')->with('success', 'عاید په بریالیتوب سره ثبت شو!');
    }

    public function show(Revenue $revenue)
    {
        $revenue->load('patient');
        return view('revenues.show', compact('revenue'));
    }

    public function edit(Revenue $revenue)
    {
        $patients = Patient::select('id', 'name', 'patient_id')->get();
        return view('revenues.edit', compact('revenue', 'patients'));
    }

    public function update(Request $request, Revenue $revenue)
    {
        $oldValues = $revenue->toArray();

        $validated = $request->validate([
            'date' => 'required|date',
            'source' => 'required|string',
            'patient_id' => 'nullable|exists:patients,id',
            'description' => 'required|string',
            'amount' => 'required|numeric|min:0',
            'payment_method' => 'nullable|string',
            'reference_number' => 'nullable|string',
            'receipt_number' => 'nullable|string',
            'category' => 'nullable|string',
            'notes' => 'nullable|string',
        ]);

        $revenue->update($validated);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => 'Revenue',
            'model_id' => $revenue->id,
            'old_values' => json_encode($oldValues),
            'new_values' => json_encode($validated),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('revenues.index')->with('success', 'د عاید معلومات تازه شول!');
    }

    public function destroy(Request $request, Revenue $revenue)
    {
        $oldValues = $revenue->toArray();

        $revenue->delete();

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => 'Revenue',
            'model_id' => $revenue->id,
            'old_values' => json_encode($oldValues),
            'new_values' => null,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('revenues.index')->with('success', 'عاید لیرې شو!');
    }
}