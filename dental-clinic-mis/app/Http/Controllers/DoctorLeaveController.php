<?php

namespace App\Http\Controllers;

use App\Models\DoctorLeave;
use App\Models\Doctor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DoctorLeaveController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->get('search');
        $doctor_id = $request->get('doctor_id');
        $leave_type = $request->get('leave_type');
        $perPage = $request->get('per_page', 15);

        try {
            $leaves = DoctorLeave::query()
                ->with('doctor.user')
                ->when($search, function($query) use ($search) {
                    $query->whereHas('doctor.user', function($q) use ($search) {
                        $q->where('name', 'like', "%{$search}%");
                    })->orWhere('leave_type', 'like', "%{$search}%");
                })
                ->when($doctor_id, function($query) use ($doctor_id) {
                    $query->where('doctor_id', $doctor_id);
                })
                ->when($leave_type, function($query) use ($leave_type) {
                    $query->where('leave_type', $leave_type);
                })
                ->latest()
                ->paginate($perPage);
        } catch (\Exception $e) {
            // If doctor_leaves table doesn't exist, return empty paginated collection
            $leaves = new \Illuminate\Pagination\LengthAwarePaginator([], 0, $perPage);
        }

        try {
            $doctors = Doctor::active()->with('user')->get();
        } catch (\Exception $e) {
            $doctors = collect();
        }

        return view('doctor-leaves.index', compact('leaves', 'doctors', 'search', 'doctor_id', 'leave_type', 'perPage'));
    }

    public function create()
    {
        try {
            $doctors = Doctor::active()->with('user')->get();
        } catch (\Exception $e) {
            $doctors = collect();
        }
        return view('doctor-leaves.create', compact('doctors'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'leave_type' => 'required|string|max:255',
            'reason' => 'nullable|string',
        ]);

        DoctorLeave::create($validated);

        return redirect()->route('doctor-leaves.index')->with('success', 'د ډاکټر رخصتی اضافه شوه!');
    }

    public function show(DoctorLeave $doctorLeave)
    {
        $doctorLeave->load('doctor.user');
        return view('doctor-leaves.show', compact('doctorLeave'));
    }

    public function edit(DoctorLeave $doctorLeave)
    {
        try {
            $doctors = Doctor::active()->with('user')->get();
        } catch (\Exception $e) {
            $doctors = collect();
        }
        return view('doctor-leaves.edit', compact('doctorLeave', 'doctors'));
    }

    public function update(Request $request, DoctorLeave $doctorLeave)
    {
        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'leave_type' => 'required|string|max:255',
            'reason' => 'nullable|string',
        ]);

        $doctorLeave->update($validated);

        return redirect()->route('doctor-leaves.index')->with('success', 'د ډاکټر رخصتی تازه شوه!');
    }

    public function destroy(DoctorLeave $doctorLeave)
    {
        $doctorLeave->delete();
        return redirect()->route('doctor-leaves.index')->with('success', 'د ډاکټر رخصتی حذف شوه!');
    }
}