<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SalaryCalculation extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_salary_id',
        'month',
        'base_salary_earned',
        'procedure_earnings',
        'bonuses',
        'deductions',
        'overtime_earnings',
        'attendance_deductions',
        'total_earnings',
        'net_salary',
        'calculated_at',
        'approved_by',
        'approved_at',
        'locked',
    ];

    protected $casts = [
        'month' => 'date',
        'base_salary_earned' => 'decimal:2',
        'procedure_earnings' => 'decimal:2',
        'bonuses' => 'decimal:2',
        'deductions' => 'decimal:2',
        'overtime_earnings' => 'decimal:2',
        'attendance_deductions' => 'decimal:2',
        'total_earnings' => 'decimal:2',
        'net_salary' => 'decimal:2',
        'calculated_at' => 'datetime',
        'approved_at' => 'datetime',
        'locked' => 'boolean',
    ];

    public function doctorSalary(): BelongsTo
    {
        return $this->belongsTo(DoctorSalary::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(SalaryPayment::class);
    }
}