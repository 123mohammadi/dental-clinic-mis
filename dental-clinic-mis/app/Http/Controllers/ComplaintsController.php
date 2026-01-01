<?php

namespace App\Http\Controllers;

use App\Models\Complaint;
use App\Models\Patient;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ComplaintsController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $status = $request->get('status');
        $perPage = $request->get('per_page', 15);

        $complaints = Complaint::with('patient')
            ->when($search, function($query) use ($search) {
                $query->where('description', 'like', "%{$search}%")
                      ->orWhere('complaint_type', 'like', "%{$search}%")
                      ->orWhereHas('patient', function($q) use ($search) {
                          $q->where('name', 'like', "%{$search}%");
                      });
            })
            ->when($status, function($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate($perPage);

        return view('complaints.index', compact('complaints', 'search', 'status', 'perPage'));
    }

    public function create()
    {
        $patients = Patient::all();
        return view('complaints.create', compact('patients'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => 'nullable|exists:patients,id',
            'complaint_date' => 'required|date',
            'complaint_type' => 'required|string|max:255',
            'description' => 'required|string',
            'reported_by' => 'required|string|max:255',
            'status' => 'required|in:open,investigating,resolved,closed',
            'resolution' => 'nullable|string',
            'resolution_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $complaint = Complaint::create($validated);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => 'Complaint',
            'model_id' => $complaint->id,
            'old_values' => null,
            'new_values' => $validated,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('complaints.index')->with('success', 'شکایت ثبت شو!');
    }

    public function show(Complaint $complaint)
    {
        $complaint->load('patient');
        return view('complaints.show', compact('complaint'));
    }

    public function edit(Complaint $complaint)
    {
        $patients = Patient::all();
        return view('complaints.edit', compact('complaint', 'patients'));
    }

    public function update(Request $request, Complaint $complaint)
    {
        $oldValues = $complaint->toArray();

        $validated = $request->validate([
            'patient_id' => 'nullable|exists:patients,id',
            'complaint_date' => 'required|date',
            'complaint_type' => 'required|string|max:255',
            'description' => 'required|string',
            'reported_by' => 'required|string|max:255',
            'status' => 'required|in:open,investigating,resolved,closed',
            'resolution' => 'nullable|string',
            'resolution_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $complaint->update($validated);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => 'Complaint',
            'model_id' => $complaint->id,
            'old_values' => json_encode($oldValues),
            'new_values' => json_encode($validated),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('complaints.index')->with('success', 'شکایت تازه شو!');
    }

    public function destroy(Request $request, Complaint $complaint)
    {
        $oldValues = $complaint->toArray();

        $complaint->delete();

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => 'Complaint',
            'model_id' => $complaint->id,
            'old_values' => json_encode($oldValues),
            'new_values' => null,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('complaints.index')->with('success', 'شکایت لیرې شو!');
    }
}