<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\DoctorSalary;
use App\Models\DoctorSalaryProcedure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class SalaryController extends Controller
{
    public function index()
    {
        Gate::authorize('viewAny', DoctorSalary::class);

        $salaries = DoctorSalary::with('doctor.user')->paginate(15);

        return view('salaries.index', compact('salaries'));
    }

    public function create(Request $request)
    {
        Gate::authorize('create', DoctorSalary::class);

        // Get all active doctors with their user info and salary status
        $doctors = Doctor::active()->with(['user', 'salary'])->get();

        return view('salaries.create', compact('doctors'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', DoctorSalary::class);

        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'salary_type' => 'required|in:fixed,per_patient,per_procedure,percentage,hybrid',
            'base_salary' => 'nullable|numeric|min:0',
            'commission_percentage' => 'nullable|numeric|min:0|max:100',
            'contract_start_date' => 'nullable|date',
            'contract_end_date' => 'nullable|date|after:contract_start_date',
            'working_days_per_week' => 'required|integer|min:1|max:7',
            'daily_working_hours' => 'required|numeric|min:1|max:24',
            'overtime_rate' => 'required|numeric|min:1',
        ]);

        // Check if doctor already has salary configured
        $existingSalary = DoctorSalary::where('doctor_id', $validated['doctor_id'])->first();
        
        if ($existingSalary) {
            // If salary exists, redirect to edit page
            return redirect()->route('salaries.edit', $existingSalary)
                ->with('info', 'This doctor already has a salary configuration. Please update it from here.');
        }

        DoctorSalary::create($validated);

        return redirect()->route('salaries.index')->with('success', 'Doctor salary created successfully.');
    }

    public function show(DoctorSalary $salary)
    {
        Gate::authorize('view', $salary);

        $salary->load(['doctor.user', 'procedures', 'bonusesDeductions', 'calculations.payments']);

        return view('salaries.show', compact('salary'));
    }

    public function edit(DoctorSalary $salary)
    {
        Gate::authorize('update', $salary);

        return view('salaries.edit', compact('salary'));
    }

    public function update(Request $request, DoctorSalary $salary)
    {
        Gate::authorize('update', $salary);

        $validated = $request->validate([
            'salary_type' => 'required|in:fixed,per_patient,per_procedure,percentage,hybrid',
            'base_salary' => 'nullable|numeric|min:0',
            'commission_percentage' => 'nullable|numeric|min:0|max:100',
            'contract_start_date' => 'nullable|date',
            'contract_end_date' => 'nullable|date|after:contract_start_date',
            'working_days_per_week' => 'required|integer|min:1|max:7',
            'daily_working_hours' => 'required|numeric|min:1|max:24',
            'overtime_rate' => 'required|numeric|min:1',
        ]);

        $salary->update($validated);

        return redirect()->route('salaries.show', $salary)->with('success', 'Doctor salary updated successfully.');
    }

    public function destroy(DoctorSalary $salary)
    {
        Gate::authorize('delete', $salary);

        $salary->delete();

        return redirect()->route('salaries.index')->with('success', 'Doctor salary deleted successfully.');
    }

    public function procedures(DoctorSalary $salary)
    {
        Gate::authorize('view', $salary);

        $procedures = $salary->procedures;

        return view('salaries.procedures', compact('salary', 'procedures'));
    }

    public function storeProcedure(Request $request, DoctorSalary $salary)
    {
        Gate::authorize('update', $salary);

        $validated = $request->validate([
            'procedure_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'share_type' => 'required|in:percentage,fixed',
            'doctor_share' => 'required|numeric|min:0',
        ]);

        $salary->procedures()->create($validated);

        return redirect()->back()->with('success', 'Procedure added successfully.');
    }

    public function updateProcedure(Request $request, DoctorSalaryProcedure $procedure)
    {
        Gate::authorize('update', $procedure->doctor->salary ?? new DoctorSalary());

        $validated = $request->validate([
            'procedure_name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'share_type' => 'required|in:percentage,fixed',
            'doctor_share' => 'required|numeric|min:0',
        ]);

        $procedure->update($validated);

        return redirect()->back()->with('success', 'Procedure updated successfully.');
    }

    public function destroyProcedure(DoctorSalaryProcedure $procedure)
    {
        Gate::authorize('update', $procedure->doctor->salary ?? new DoctorSalary());

        $procedure->delete();

        return redirect()->back()->with('success', 'Procedure deleted successfully.');
    }
}