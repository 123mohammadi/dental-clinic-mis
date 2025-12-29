<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class SalaryExport implements FromCollection, WithHeadings
{
    protected $data;

    public function __construct(Collection $data)
    {
        $this->data = $data;
    }

    public function collection()
    {
        return $this->data->map(function ($calculation) {
            return [
                'doctor_name' => $calculation->doctorSalary?->doctor?->user?->name ?? 'N/A',
                'month' => $calculation->month ? \Carbon\Carbon::parse($calculation->month)->format('Y-m') : 'N/A',
                'base_salary_earned' => $calculation->base_salary_earned ?? 0,
                'procedure_earnings' => $calculation->procedure_earnings ?? 0,
                'bonuses' => $calculation->bonuses ?? 0,
                'deductions' => $calculation->deductions ?? 0,
                'overtime_earnings' => $calculation->overtime_earnings ?? 0,
                'attendance_deductions' => $calculation->attendance_deductions ?? 0,
                'total_earnings' => $calculation->total_earnings ?? 0,
                'net_salary' => $calculation->net_salary ?? 0,
                'status' => ($calculation->locked ?? false) ? 'Approved' : 'Pending',
            ];
        });
    }

    public function headings(): array
    {
        return [
            'Doctor Name',
            'Month',
            'Base Salary Earned',
            'Procedure Earnings',
            'Bonuses',
            'Deductions',
            'Overtime Earnings',
            'Attendance Deductions',
            'Total Earnings',
            'Net Salary',
            'Status',
        ];
    }
}