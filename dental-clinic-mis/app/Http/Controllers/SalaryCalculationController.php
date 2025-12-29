<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\SalaryCalculation;
use App\Services\SalaryCalculationService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Carbon\Carbon;

class SalaryCalculationController extends Controller
{
    protected $salaryService;

    public function __construct(SalaryCalculationService $salaryService)
    {
        $this->salaryService = $salaryService;
    }

    public function index(Request $request)
    {
        Gate::authorize('viewAny', SalaryCalculation::class);

        $query = SalaryCalculation::with(['doctorSalary.doctor.user', 'approvedBy']);

        if ($request->filled('month')) {
            $query->where('month', $request->month . '-01');
        }

        if ($request->filled('doctor_id')) {
            $doctor = Doctor::find($request->doctor_id);
            if ($doctor && $doctor->salary) {
                $query->where('doctor_salary_id', $doctor->salary->id);
            }
        }

        $calculations = $query->orderBy('month', 'desc')->paginate(15);

        $doctors = Doctor::active()->with('user')->get();

        return view('salary-calculations.index', compact('calculations', 'doctors'));
    }

    public function create()
    {
        Gate::authorize('create', SalaryCalculation::class);

        $doctors = Doctor::active()->whereHas('salary')->with(['user', 'salary'])->get();

        return view('salary-calculations.create', compact('doctors'));
    }

    public function store(Request $request)
    {
        Gate::authorize('create', SalaryCalculation::class);

        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'month' => 'required|date_format:Y-m',
        ]);

        $month = Carbon::createFromFormat('Y-m', $validated['month'])->startOfMonth();

        $doctor = \App\Models\Doctor::findOrFail($validated['doctor_id']);
        if (!$doctor->salary) {
            return redirect()->back()->withErrors(['doctor_id' => 'Doctor does not have salary configuration.']);
        }

        // Check if calculation already exists
        $existing = SalaryCalculation::where('doctor_salary_id', $doctor->salary->id)
            ->where('month', $month)
            ->first();

        if ($existing) {
            return redirect()->back()->withErrors(['month' => 'Salary calculation already exists for this month.']);
        }

        $calculation = $this->salaryService->calculateMonthlySalary($validated['doctor_id'], $month);

        return redirect()->route('salary-calculations.show', $calculation)->with('success', 'Salary calculation created successfully.');
    }

    public function show(SalaryCalculation $calculation)
    {
        Gate::authorize('view', $calculation);

        $calculation->load(['doctorSalary.doctor.user', 'approvedBy', 'payments']);

        return view('salary-calculations.show', compact('calculation'));
    }

    public function edit(SalaryCalculation $calculation)
    {
        Gate::authorize('update', $calculation);

        if ($calculation->locked) {
            return redirect()->back()->withErrors(['locked' => 'Cannot edit locked calculation.']);
        }

        return view('salary-calculations.edit', compact('calculation'));
    }

    public function update(Request $request, SalaryCalculation $calculation)
    {
        Gate::authorize('update', $calculation);

        if ($calculation->locked) {
            return redirect()->back()->withErrors(['locked' => 'Cannot edit locked calculation.']);
        }

        $validated = $request->validate([
            'base_salary_earned' => 'required|numeric|min:0',
            'procedure_earnings' => 'required|numeric|min:0',
            'bonuses' => 'required|numeric|min:0',
            'deductions' => 'required|numeric|min:0',
            'overtime_earnings' => 'required|numeric|min:0',
            'attendance_deductions' => 'required|numeric|min:0',
        ]);

        $calculation->update($validated);
        $calculation->update([
            'total_earnings' => $validated['base_salary_earned'] + $validated['procedure_earnings'] + $validated['bonuses'] + $validated['overtime_earnings'],
            'net_salary' => $validated['base_salary_earned'] + $validated['procedure_earnings'] + $validated['bonuses'] + $validated['overtime_earnings'] - $validated['deductions'] - $validated['attendance_deductions'],
        ]);

        return redirect()->route('salary-calculations.show', $calculation)->with('success', 'Salary calculation updated successfully.');
    }

    public function approve(SalaryCalculation $calculation)
    {
        Gate::authorize('approve', $calculation);

        if ($calculation->locked) {
            return redirect()->back()->withErrors(['locked' => 'Calculation is already approved.']);
        }

        $calculation->update([
            'approved_by' => auth()->id(),
            'approved_at' => now(),
            'locked' => true,
        ]);

        return redirect()->back()->with('success', 'Salary calculation approved successfully.');
    }

    public function preview(Request $request)
    {
        $validated = $request->validate([
            'doctor_id' => 'required|exists:doctors,id',
            'month' => 'required|date_format:Y-m',
        ]);

        $month = Carbon::createFromFormat('Y-m', $validated['month'])->startOfMonth();

        try {
            $preview = $this->salaryService->previewMonthlySalary($validated['doctor_id'], $month);
            return response()->json($preview);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function recalculate(SalaryCalculation $calculation)
    {
        Gate::authorize('update', $calculation);

        if ($calculation->locked) {
            return redirect()->back()->withErrors(['locked' => 'Cannot recalculate locked calculation.']);
        }

        $newCalculation = $this->salaryService->calculateMonthlySalary($calculation->doctorSalary->doctor->id, $calculation->month);

        return redirect()->route('salary-calculations.show', $newCalculation)->with('success', 'Salary calculation recalculated successfully.');
    }

    public function bulkCalculate(Request $request)
    {
        Gate::authorize('create', SalaryCalculation::class);

        $validated = $request->validate([
            'month' => 'required|date_format:Y-m',
        ]);

        $month = Carbon::createFromFormat('Y-m', $validated['month'])->startOfMonth();

        // Get all active doctors with salary configurations
        $doctors = Doctor::active()->whereHas('salary')->with('salary')->get();

        $calculations = [];
        $skipped = [];

        foreach ($doctors as $doctor) {
            try {
                // Check if calculation already exists
                $existing = SalaryCalculation::where('doctor_salary_id', $doctor->salary->id)
                    ->where('month', $month)
                    ->first();

                if ($existing) {
                    $skipped[] = $doctor->user->name;
                    continue;
                }

                $calculation = $this->salaryService->calculateMonthlySalary($doctor->id, $month);
                $calculations[] = $calculation;
            } catch (\Exception $e) {
                $skipped[] = $doctor->user->name . ' (Error: ' . $e->getMessage() . ')';
            }
        }

        $message = count($calculations) . ' salary calculations created successfully.';
        if (!empty($skipped)) {
            $message .= ' ' . count($skipped) . ' calculations were skipped (already exist or errors): ' . implode(', ', $skipped);
        }

        return redirect()->route('salary-calculations.index')->with('success', $message);
    }
}