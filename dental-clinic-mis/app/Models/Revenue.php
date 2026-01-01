<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Revenue extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'source',
        'patient_id',
        'description',
        'amount',
        'payment_method',
        'reference_number',
        'received_by',
        'receipt_number',
        'category',
        'notes',
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
    ];

    // Relationships
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // Scopes
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    public function scopeBySource($query, $source)
    {
        return $query->where('source', $source);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeForPatient($query, $patientId)
    {
        return $query->where('patient_id', $patientId);
    }

    // Accessors
    public function getSourceLabelAttribute()
    {
        return match($this->source) {
            'patient_treatment' => 'د ناروغانو درملنه',
            'lab_services' => 'د لابراتوار خدمات',
            'medicine_sales' => 'د دواګانو پلور',
            'other' => 'بل',
            default => ucfirst(str_replace('_', ' ', $this->source))
        };
    }

    public function getPaymentMethodLabelAttribute()
    {
        return match($this->payment_method) {
            'cash' => 'نغدي',
            'card' => 'کارت',
            'bank_transfer' => 'بانک انتقال',
            'check' => 'چیک',
            'online' => 'آنلاین',
            default => ucfirst($this->payment_method ?? '')
        };
    }
}