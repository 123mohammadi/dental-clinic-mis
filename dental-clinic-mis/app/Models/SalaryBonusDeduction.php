<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalaryBonusDeduction extends Model
{
    use HasFactory;

    protected $table = 'salary_bonuses_deductions';

    protected $fillable = [
        'doctor_id',
        'type',
        'category',
        'amount',
        'description',
        'date',
    ];

    protected $casts = [
        'amount' => 'decimal:2',
        'date' => 'date',
    ];

    public function doctorSalary(): BelongsTo
    {
        return $this->belongsTo(DoctorSalary::class);
    }

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class, 'doctor_id');
    }
}