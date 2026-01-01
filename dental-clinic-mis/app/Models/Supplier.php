<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_name',
        'contact_person_name',
        'phone',
        'email',
        'address',
        'product_service_type',
        'contract_details',
        'payment_terms',
        'bank_information',
        'outstanding_balance',
        'last_purchase_date',
        'status',
        'notes',
    ];

    protected $casts = [
        'outstanding_balance' => 'decimal:2',
        'last_purchase_date' => 'date',
    ];

    // Relationships
    public function purchases()
    {
        return $this->hasMany(InventoryTransaction::class, 'supplier_id');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeByType($query, $type)
    {
        return $query->where('product_service_type', $type);
    }

    public function scopeWithOutstandingBalance($query)
    {
        return $query->where('outstanding_balance', '>', 0);
    }

    // Accessors
    public function getProductServiceTypeLabelAttribute()
    {
        return match($this->product_service_type) {
            'medical_supplies' => 'طبي سامانونه',
            'dental_equipment' => 'د دېنټل تجهیزات',
            'medicines' => 'دواګانې',
            'cleaning_supplies' => 'د صفایي سامانونه',
            'office_supplies' => 'د دفتر سامانونه',
            'other' => 'بل',
            default => ucfirst(str_replace('_', ' ', $this->product_service_type))
        };
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'active' => 'فعال',
            'inactive' => 'غیر فعال',
            default => ucfirst($this->status)
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'active' => 'green',
            'inactive' => 'red',
            default => 'gray'
        };
    }

    public function getPaymentTermsLabelAttribute()
    {
        return match($this->payment_terms) {
            'net_30' => 'Net 30 ورځې',
            'net_60' => 'Net 60 ورځې',
            'net_90' => 'Net 90 ورځې',
            'cash' => 'نغدي',
            default => $this->payment_terms
        };
    }
}