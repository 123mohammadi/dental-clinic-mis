<?php

namespace App\Http\Controllers;

use App\Models\Equipment;
use App\Models\AuditLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EquipmentController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $category = $request->get('category');
        $status = $request->get('status');
        $perPage = $request->get('per_page', 15);

        $equipments = Equipment::query()
            ->when($search, function($query) use ($search) {
                $query->where('name', 'like', "%{$search}%")
                      ->orWhere('model', 'like', "%{$search}%")
                      ->orWhere('serial_number', 'like', "%{$search}%");
            })
            ->when($category, function($query) use ($category) {
                $query->where('category', $category);
            })
            ->when($status, function($query) use ($status) {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate($perPage);

        $categories = ['Dental Chair', 'X-Ray Machine', 'Autoclave', 'Handpieces', 'Light Curing Unit', 'Ultrasonic Scaler', 'Compressor', 'Suction Unit', 'Sterilizer', 'Other'];
        $statuses = ['working', 'broken', 'under_maintenance'];

        return view('equipments.index', compact('equipments', 'categories', 'statuses', 'search', 'category', 'status', 'perPage'));
    }

    public function create()
    {
        $categories = ['Dental Chair', 'X-Ray Machine', 'Autoclave', 'Handpieces', 'Light Curing Unit', 'Ultrasonic Scaler', 'Compressor', 'Suction Unit', 'Sterilizer', 'Other'];
        return view('equipments.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'model' => 'nullable|string|max:255',
            'brand' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255|unique:equipments',
            'purchase_date' => 'required|date',
            'purchase_cost' => 'required|numeric|min:0',
            'supplier_name' => 'nullable|string|max:255',
            'warranty_period_months' => 'nullable|integer|min:0',
            'warranty_expiry_date' => 'nullable|date',
            'status' => 'required|in:working,broken,under_maintenance',
            'maintenance_schedule' => 'nullable|string',
            'last_maintenance_date' => 'nullable|date',
            'next_maintenance_date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'responsible_person' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $equipment = Equipment::create($validated);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'created',
            'model_type' => 'Equipment',
            'model_id' => $equipment->id,
            'old_values' => null,
            'new_values' => $validated,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('equipments.index')->with('success', 'سامان په بریالیتوب سره ثبت شو!');
    }

    public function show(Equipment $equipment)
    {
        return view('equipments.show', compact('equipment'));
    }

    public function edit(Equipment $equipment)
    {
        $categories = ['Dental Chair', 'X-Ray Machine', 'Autoclave', 'Handpieces', 'Light Curing Unit', 'Ultrasonic Scaler', 'Compressor', 'Suction Unit', 'Sterilizer', 'Other'];
        return view('equipments.edit', compact('equipment', 'categories'));
    }

    public function update(Request $request, Equipment $equipment)
    {
        $oldValues = $equipment->toArray();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'category' => 'required|string|max:255',
            'model' => 'nullable|string|max:255',
            'brand' => 'nullable|string|max:255',
            'serial_number' => 'nullable|string|max:255|unique:equipments,serial_number,' . $equipment->id,
            'purchase_date' => 'required|date',
            'purchase_cost' => 'required|numeric|min:0',
            'supplier_name' => 'nullable|string|max:255',
            'warranty_period_months' => 'nullable|integer|min:0',
            'warranty_expiry_date' => 'nullable|date',
            'status' => 'required|in:working,broken,under_maintenance',
            'maintenance_schedule' => 'nullable|string',
            'last_maintenance_date' => 'nullable|date',
            'next_maintenance_date' => 'nullable|date',
            'location' => 'nullable|string|max:255',
            'responsible_person' => 'nullable|string|max:255',
            'notes' => 'nullable|string',
        ]);

        $equipment->update($validated);

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'updated',
            'model_type' => 'Equipment',
            'model_id' => $equipment->id,
            'old_values' => json_encode($oldValues),
            'new_values' => json_encode($validated),
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('equipments.index')->with('success', 'د سامان معلومات تازه شول!');
    }

    public function destroy(Request $request, Equipment $equipment)
    {
        $oldValues = $equipment->toArray();

        $equipment->delete();

        // Audit Log
        AuditLog::create([
            'user_id' => Auth::id(),
            'action' => 'deleted',
            'model_type' => 'Equipment',
            'model_id' => $equipment->id,
            'old_values' => json_encode($oldValues),
            'new_values' => null,
            'ip_address' => $request->ip(),
        ]);

        return redirect()->route('equipments.index')->with('success', 'سامان لیرې شو!');
    }

    public function maintenanceHistory(Equipment $equipment)
    {
        $maintenances = $equipment->maintenanceRecords()->latest('maintenance_date')->paginate(15);

        return view('maintenance.index', compact('maintenances', 'equipment'));
    }
}