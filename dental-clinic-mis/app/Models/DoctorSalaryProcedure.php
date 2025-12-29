<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorSalaryProcedure extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'procedure_name',
        'price',
        'share_type',
        'doctor_share',
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'doctor_share' => 'decimal:2',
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