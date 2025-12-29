<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SalaryPayment extends Model
{
    use HasFactory;

    protected $fillable = [
        'salary_calculation_id',
        'payment_date',
        'amount',
        'payment_method',
        'transaction_reference',
        'status',
        'remarks',
    ];

    protected $casts = [
        'payment_date' => 'date',
        'amount' => 'decimal:2',
    ];

    public function salaryCalculation(): BelongsTo
    {
        return $this->belongsTo(SalaryCalculation::class);
    }
}