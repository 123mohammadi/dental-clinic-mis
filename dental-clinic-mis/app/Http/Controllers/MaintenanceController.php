<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use App\Models\Equipment;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MaintenanceController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $equipment_id = $request->get('equipment_id');
        $type = $request->get('type');
        $perPage = $request->get('per_page', 15);

        $maintenances = Maintenance::with('equipment')
            ->when($search, function($query) use ($search) {
                $query->where('problem_description', 'like', "%{$search}%")
                      ->orWhere('work_done', 'like', "%{$search}%")
                      ->orWhere('technician_name', 'like', "%{$search}%");
            })
            ->when($equipment_id, function($query) use ($equipment_id) {
                $query->where('equipment_id', $equipment_id);
            })
            ->when($type, function($query) use ($type) {
                $query->where('maintenance_type', $type);
            })
            ->latest('maintenance_date')
            ->paginate($perPage);

        $equipments = Equipment::all();
        $types = ['regular', 'repair', 'emergency'];

        return view('maintenance.index', compact('maintenances', 'equipments', 'types', 'search', 'equipment_id', 'type', 'perPage'));
    }

    public function create()
    {
        $equipments = Equipment::all();
        $types = ['regular', 'repair', 'emergency'];
        return view('maintenance.create', compact('equipments', 'types'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'equipment_id' => 'required|exists:equipments,id',
            'maintenance_date' => 'required|date',
            'maintenance_type' => 'required|in:routine,repair,emergency',
            'problem_description' => 'nullable|string',
            'work_done' => 'nullable|string',
            'parts_used' => 'nullable|string',
            'cost' => 'nullable|numeric|min:0',
            'technician_name' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'next_maintenance_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $maintenance = Maintenance::create($validated);

        // Update equipment's last maintenance date
        $equipment = Equipment::find($validated['equipment_id']);
        $equipment->update([
            'last_maintenance_date' => $validated['maintenance_date'],
            'next_maintenance_date' => $validated['next_maintenance_date'] ?? $equipment->next_maintenance_date,
        ]);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => 'Maintenance',
            'model_id' => $maintenance->id,
            'old_values' => null,
            'new_values' => $validated,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('maintenance.index')->with('success', 'د ساتنې ریکارډ په بریالیتوب سره ثبت شو!');
    }

    public function show(Maintenance $maintenance)
    {
        $maintenance->load('equipment');
        return view('maintenance.show', compact('maintenance'));
    }

    public function edit(Maintenance $maintenance)
    {
        $equipments = Equipment::all();
        $types = ['regular', 'repair', 'emergency'];
        return view('maintenance.edit', compact('maintenance', 'equipments', 'types'));
    }

    public function update(Request $request, Maintenance $maintenance)
    {
        $oldValues = $maintenance->toArray();

        $validated = $request->validate([
            'equipment_id' => 'required|exists:equipments,id',
            'maintenance_date' => 'required|date',
            'maintenance_type' => 'required|in:routine,repair,emergency',
            'problem_description' => 'nullable|string',
            'work_done' => 'nullable|string',
            'parts_used' => 'nullable|string',
            'cost' => 'nullable|numeric|min:0',
            'technician_name' => 'nullable|string|max:255',
            'company_name' => 'nullable|string|max:255',
            'next_maintenance_date' => 'nullable|date',
            'notes' => 'nullable|string',
        ]);

        $maintenance->update($validated);

        // Update equipment's maintenance dates
        $equipment = Equipment::find($validated['equipment_id']);
        $equipment->update([
            'last_maintenance_date' => $validated['maintenance_date'],
            'next_maintenance_date' => $validated['next_maintenance_date'] ?? $equipment->next_maintenance_date,
        ]);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => 'Maintenance',
            'model_id' => $maintenance->id,
            'old_values' => json_encode($oldValues),
            'new_values' => json_encode($validated),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('maintenance.index')->with('success', 'د ساتنې ریکارډ تازه شو!');
    }

    public function destroy(Request $request, Maintenance $maintenance)
    {
        $oldValues = $maintenance->toArray();

        $maintenance->delete();

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => 'Maintenance',
            'model_id' => $maintenance->id,
            'old_values' => json_encode($oldValues),
            'new_values' => null,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('maintenance.index')->with('success', 'د ساتنې ریکارډ لیرې شو!');
    }
}