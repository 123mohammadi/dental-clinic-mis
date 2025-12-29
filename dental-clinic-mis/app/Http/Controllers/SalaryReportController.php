<?php

namespace App\Http\Controllers;

use App\Models\Doctor;
use App\Models\SalaryCalculation;
use App\Exports\SalaryExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Maatwebsite\Excel\Facades\Excel;
use PDF;

class SalaryReportController extends Controller
{
    public function index(Request $request)
    {
        Gate::authorize('viewAny', SalaryCalculation::class);

        $query = SalaryCalculation::with(['doctorSalary.doctor.user']);

        if ($request->filled('month')) {
            $query->where('month', $request->month . '-01');
        }

        if ($request->filled('year')) {
            $query->whereYear('month', $request->year);
        }

        if ($request->filled('doctor_id')) {
            $query->whereHas('doctorSalary', function($q) use ($request) {
                $q->where('doctor_id', $request->doctor_id);
            });
        }

        $reports = $query->orderBy('month', 'desc')->get();

        $doctors = Doctor::active()->with('user')->get();

        return view('salary-reports.index', compact('reports', 'doctors'));
    }

    public function doctorHistory(Request $request, Doctor $doctor)
    {
        Gate::authorize('viewAny', SalaryCalculation::class);

        $query = SalaryCalculation::whereHas('doctorSalary', function($q) use ($doctor) {
            $q->where('doctor_id', $doctor->id);
        })->with('payments');

        if ($request->filled('year')) {
            $query->whereYear('month', $request->year);
        }

        $history = $query->orderBy('month', 'desc')->get();

        return view('salary-reports.doctor-history', compact('doctor', 'history'));
    }

    public function monthlyReport(Request $request)
    {
        $month = $request->get('month');
        if (!$month) {
            return redirect()->back()->withErrors(['month' => 'Month is required']);
        }

        $calculations = SalaryCalculation::with(['doctorSalary.doctor.user'])
            ->where('month', $month . '-01')
            ->orderBy('net_salary', 'desc')
            ->get();

        $totalSalaries = $calculations->sum('net_salary');
        $totalBonuses = $calculations->sum('bonuses');
        $totalDeductions = $calculations->sum('deductions');

        return view('salary-reports.monthly', compact('calculations', 'totalSalaries', 'totalBonuses', 'totalDeductions', 'month'));
    }

    public function yearlyReport(Request $request)
    {
        $year = $request->get('year');
        if (!$year) {
            return redirect()->back()->withErrors(['year' => 'Year is required']);
        }

        $calculations = SalaryCalculation::with(['doctorSalary.doctor.user'])
            ->whereYear('month', $year)
            ->orderBy('doctor_salary_id')
            ->orderBy('month')
            ->get()
            ->groupBy('doctor_salary_id');

        $yearlySummary = [];
        foreach ($calculations as $doctorId => $doctorCalculations) {
            $yearlySummary[$doctorId] = [
                'doctor' => $doctorCalculations->first()->doctorSalary->doctor,
                'total_salary' => $doctorCalculations->sum('net_salary'),
                'total_bonuses' => $doctorCalculations->sum('bonuses'),
                'total_deductions' => $doctorCalculations->sum('deductions'),
                'months_count' => $doctorCalculations->count(),
                'average_salary' => $doctorCalculations->avg('net_salary'),
            ];
        }

        return view('salary-reports.yearly', compact('yearlySummary', 'year'));
    }

    public function export(Request $request)
    {
        Gate::authorize('viewAny', SalaryCalculation::class);

        $format = $request->get('format', 'pdf');

        // Get all salary calculations with relationships
        $data = SalaryCalculation::with(['doctorSalary.doctor.user', 'approvedBy'])
            ->orderBy('month', 'desc')
            ->get();

        if ($data->isEmpty()) {
            return response('No salary calculations found.', 404);
        }

        if ($format === 'excel') {
            return Excel::download(new SalaryExport($data), 'salary-report.xlsx');
        } else {
            // For PDF, return a simple HTML response instead of PDF for now
            return response(view('salary-reports.pdf', compact('data')));
        }
    }

    public function payslip(SalaryCalculation $calculation)
    {
        Gate::authorize('view', $calculation);

        $calculation->load(['doctorSalary.doctor.user', 'payments', 'approvedBy']);

        $pdf = PDF::loadView('salary-reports.payslip', compact('calculation'));
        return $pdf->download('payslip-' . $calculation->doctorSalary->doctor->user->name . '-' . $calculation->month->format('Y-m') . '.pdf');
    }
}