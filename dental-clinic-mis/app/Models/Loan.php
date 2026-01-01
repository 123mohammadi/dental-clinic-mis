<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Loan extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'loan_amount',
        'disbursement_date',
        'reason',
        'repayment_period',
        'repayment_date',
        'remaining_amount',
        'status',
        'notes',
    ];

    protected $casts = [
        'loan_amount' => 'decimal:2',
        'disbursement_date' => 'date',
        'repayment_date' => 'date',
        'remaining_amount' => 'decimal:2',
    ];

    // Relationships
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function installments()
    {
        return $this->hasMany(LoanInstallment::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopeDefaulted($query)
    {
        return $query->where('status', 'defaulted');
    }

    public function scopeForPatient($query, $patientId)
    {
        return $query->where('patient_id', $patientId);
    }

    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now())
                    ->where('status', 'active');
    }

    // Accessors
    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'active' => 'فعال',
            'completed' => 'بشپړ شوی',
            'defaulted' => 'ناکام',
            default => ucfirst($this->status)
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'active' => 'blue',
            'completed' => 'green',
            'defaulted' => 'red',
            default => 'gray'
        };
    }

    public function getPaidAmountAttribute()
    {
        return $this->total_amount - $this->remaining_balance;
    }

    public function getProgressPercentageAttribute()
    {
        if ($this->total_amount == 0) return 0;
        return round(($this->paid_amount / $this->total_amount) * 100, 2);
    }

    public function getIsOverdueAttribute()
    {
        return $this->due_date->isPast() && $this->status === 'active';
    }
}