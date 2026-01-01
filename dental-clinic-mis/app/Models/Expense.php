<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Expense extends Model
{
    use HasFactory;

    protected $fillable = [
        'date',
        'category',
        'description',
        'amount',
        'payment_method',
        'paid_to',
        'bill_number',
        'approved_by',
        'status',
        'notes',
        'documents',
    ];

    protected $casts = [
        'date' => 'date',
        'amount' => 'decimal:2',
        'documents' => 'array',
    ];

    // Scopes
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('date', [$startDate, $endDate]);
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopePaid($query)
    {
        return $query->where('status', 'paid');
    }

    // Accessors
    public function getCategoryLabelAttribute()
    {
        return match($this->category) {
            'salaries' => 'معاشونه',
            'rent' => 'کرایه',
            'electricity_water_gas' => 'بريښنا/اوبه/ګاز',
            'supplies_purchase' => 'د سامانونو پیرود',
            'material_purchase' => 'د موادو خریداري',
            'maintenance_repair' => 'د ساتنې/مرمت',
            'lab_costs' => 'د لابراتوار لګښتونه',
            'medicine_purchase' => 'د دواګانو خریداري',
            'transport' => 'ټرانسپورټ',
            'marketing_advertising' => 'مارکیټینګ/اعلانات',
            'internet_phone' => 'انترنیټ/تلیفون',
            'cleaning' => 'د صفایي لګښتونه',
            'commission' => 'کمیشن',
            'tax' => 'ټکس',
            'insurance' => 'بیمه',
            'other' => 'بل مصارف',
            default => ucfirst(str_replace('_', ' ', $this->category))
        };
    }

    public function getPaymentMethodLabelAttribute()
    {
        return match($this->payment_method) {
            'cash' => 'نغدي',
            'check' => 'چیک',
            'bank_transfer' => 'بانک انتقال',
            default => ucfirst($this->payment_method ?? '')
        };
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'pending' => 'معلقه',
            'paid' => 'تادیه شوې',
            default => ucfirst($this->status)
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pending' => 'yellow',
            'paid' => 'green',
            default => 'gray'
        };
    }

    public function getDocumentsArrayAttribute()
    {
        return $this->documents ?? [];
    }
}