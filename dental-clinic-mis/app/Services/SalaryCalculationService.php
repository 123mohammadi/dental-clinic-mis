<?php

namespace App\Services;

use App\Models\Doctor;
use App\Models\DoctorAttendance;
use App\Models\DoctorLeave;
use App\Models\SalaryBonusDeduction;
use App\Models\SalaryCalculation;
use App\Models\Treatment;
use Carbon\Carbon;

class SalaryCalculationService
{
    public function calculateMonthlySalary($doctorId, Carbon $month)
    {
        $doctor = Doctor::with(['salary', 'salary.procedures'])->findOrFail($doctorId);
        $salary = $doctor->salary;

        if (!$salary) {
            throw new \Exception('Doctor salary configuration not found.');
        }

        $endOfMonth = $month->copy()->endOfMonth();

        // Calculate base salary earned
        $baseSalaryEarned = $this->calculateBaseSalary($salary, $month, $endOfMonth);

        // Calculate procedure earnings
        $procedureEarnings = $this->calculateProcedureEarnings($doctor, $month, $endOfMonth);

        // Calculate bonuses
        $bonuses = $this->calculateBonuses($doctor, $month, $endOfMonth);

        // Calculate deductions
        $deductions = $this->calculateDeductions($doctor, $month, $endOfMonth);

        // Calculate overtime earnings
        $overtimeEarnings = $this->calculateOvertimeEarnings($doctor, $month, $endOfMonth);

        // Calculate attendance deductions
        $attendanceDeductions = $this->calculateAttendanceDeductions($doctor, $month, $endOfMonth);

        $totalEarnings = $baseSalaryEarned + $procedureEarnings + $bonuses + $overtimeEarnings;
        $netSalary = $totalEarnings - $deductions - $attendanceDeductions;

        return SalaryCalculation::updateOrCreate(
            [
                'doctor_salary_id' => $doctor->salary->id,
                'month' => $month->toDateString(),
            ],
            [
                'base_salary_earned' => $baseSalaryEarned,
                'procedure_earnings' => $procedureEarnings,
                'bonuses' => $bonuses,
                'deductions' => $deductions,
                'overtime_earnings' => $overtimeEarnings,
                'attendance_deductions' => $attendanceDeductions,
                'total_earnings' => $totalEarnings,
                'net_salary' => $netSalary,
                'calculated_at' => now(),
            ]
        );
    }

    public function previewMonthlySalary($doctorId, Carbon $month)
    {
        $doctor = Doctor::with(['salary', 'salary.procedures'])->findOrFail($doctorId);
        $salary = $doctor->salary;

        if (!$salary) {
            return ['error' => 'Doctor salary configuration not found.'];
        }

        $endOfMonth = $month->copy()->endOfMonth();

        $baseSalaryEarned = $this->calculateBaseSalary($salary, $month, $endOfMonth);
        $procedureEarnings = $this->calculateProcedureEarnings($doctor, $month, $endOfMonth);
        $bonuses = $this->calculateBonuses($doctor, $month, $endOfMonth);
        $deductions = $this->calculateDeductions($doctor, $month, $endOfMonth);
        $overtimeEarnings = $this->calculateOvertimeEarnings($doctor, $month, $endOfMonth);
        $attendanceDeductions = $this->calculateAttendanceDeductions($doctor, $month, $endOfMonth);

        $totalEarnings = $baseSalaryEarned + $procedureEarnings + $bonuses + $overtimeEarnings;
        $netSalary = $totalEarnings - $deductions - $attendanceDeductions;

        return [
            'base_salary_earned' => $baseSalaryEarned,
            'procedure_earnings' => $procedureEarnings,
            'bonuses' => $bonuses,
            'deductions' => $deductions,
            'overtime_earnings' => $overtimeEarnings,
            'attendance_deductions' => $attendanceDeductions,
            'total_earnings' => $totalEarnings,
            'net_salary' => $netSalary,
        ];
    }

    private function calculateBaseSalary($salary, Carbon $start, Carbon $end)
    {
        if ($salary->salary_type === 'fixed' || $salary->salary_type === 'hybrid') {
            $baseSalary = $salary->base_salary ?? 0;

            // For fixed salary, return full monthly amount
            if ($salary->salary_type === 'fixed') {
                return $baseSalary;
            }

            // For hybrid, calculate prorated based on working days
            $workingDays = $this->getWorkingDaysInMonth($salary, $start, $end);
            $totalWorkingDays = $salary->working_days_per_week * 4; // Approximate monthly working days
            return ($baseSalary / $totalWorkingDays) * $workingDays;
        }

        return 0;
    }

    private function calculateProcedureEarnings(Doctor $doctor, Carbon $start, Carbon $end)
    {
        $totalEarnings = 0;

        // Get treatments for the month
        $treatments = Treatment::where('doctor_id', $doctor->user_id)
            ->whereBetween('created_at', [$start, $end])
            ->with('treatmentType')
            ->get();

        foreach ($treatments as $treatment) {
            $procedure = $doctor->salary?->procedures()
                ->where('procedure_name', $treatment->treatmentType->name ?? $treatment->procedure_type)
                ->first();

            if ($procedure) {
                if ($procedure->share_type === 'percentage') {
                    $totalEarnings += ($treatment->cost * $procedure->doctor_share) / 100;
                } else {
                    $totalEarnings += $procedure->doctor_share;
                }
            }
        }

        return $totalEarnings;
    }

    private function calculateBonuses(Doctor $doctor, Carbon $start, Carbon $end)
    {
        if (!$doctor->salary) return 0;

        return SalaryBonusDeduction::where('doctor_salary_id', $doctor->salary->id)
            ->where('type', 'bonus')
            ->whereBetween('date', [$start, $end])
            ->sum('amount');
    }

    private function calculateDeductions(Doctor $doctor, Carbon $start, Carbon $end)
    {
        if (!$doctor->salary) return 0;

        return SalaryBonusDeduction::where('doctor_salary_id', $doctor->salary->id)
            ->where('type', 'deduction')
            ->whereBetween('date', [$start, $end])
            ->sum('amount');
    }

    private function calculateOvertimeEarnings(Doctor $doctor, Carbon $start, Carbon $end)
    {
        // This would need attendance records with overtime hours
        // For now, return 0
        return 0;
    }

    private function calculateAttendanceDeductions(Doctor $doctor, Carbon $start, Carbon $end)
    {
        $salary = $doctor->salary;
        if (!$salary) return 0;

        $attendances = DoctorAttendance::where('doctor_id', $doctor->id)
            ->whereBetween('date', [$start, $end])
            ->get();

        $deductions = 0;
        $dailyRate = ($salary->base_salary ?? 0) / ($salary->working_days_per_week * 4);

        foreach ($attendances as $attendance) {
            if ($attendance->status === 'absent') {
                $deductions += $dailyRate;
            } elseif ($attendance->status === 'half_day') {
                $deductions += $dailyRate / 2;
            }

            // Add late penalties if configured
            if ($attendance->late_minutes > 0 && $salary->late_penalty_rate) {
                $latePenalty = ($attendance->late_minutes / 60) * $salary->late_penalty_rate;
                $deductions += $latePenalty;
            }
        }

        return $deductions;
    }

    private function getWorkingDaysInMonth($salary, Carbon $start, Carbon $end)
    {
        $workingDays = 0;
        $current = $start->copy();

        // Get working days from the doctor model
        $doctorWorkingDays = $salary->doctor->working_days ?? ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'];

        while ($current <= $end) {
            $dayName = strtolower($current->format('l'));
            if (in_array($dayName, $doctorWorkingDays)) {
                $workingDays++;
            }
            $current->addDay();
        }

        return $workingDays;
    }
}