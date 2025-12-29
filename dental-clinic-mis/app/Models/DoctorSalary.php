<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class DoctorSalary extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'salary_type',
        'base_salary',
        'commission_percentage',
        'contract_start_date',
        'contract_end_date',
        'working_days_per_week',
        'daily_working_hours',
        'overtime_rate',
    ];

    protected $casts = [
        'base_salary' => 'decimal:2',
        'commission_percentage' => 'decimal:2',
        'contract_start_date' => 'date',
        'contract_end_date' => 'date',
        'daily_working_hours' => 'decimal:2',
        'overtime_rate' => 'decimal:2',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function procedures(): HasMany
    {
        return $this->hasMany(DoctorSalaryProcedure::class);
    }

    public function bonusesDeductions(): HasMany
    {
        return $this->hasMany(SalaryBonusDeduction::class);
    }

    public function calculations(): HasMany
    {
        return $this->hasMany(SalaryCalculation::class);
    }
}