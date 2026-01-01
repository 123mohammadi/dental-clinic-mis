<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Equipment extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'model',
        'brand',
        'serial_number',
        'purchase_date',
        'purchase_cost',
        'supplier_name',
        'warranty_period_months',
        'warranty_expiry_date',
        'status',
        'maintenance_schedule',
        'last_maintenance_date',
        'next_maintenance_date',
        'location',
        'responsible_person',
        'notes',
    ];

    protected $casts = [
        'purchase_date' => 'date',
        'purchase_cost' => 'decimal:2',
        'warranty_expiry_date' => 'date',
        'last_maintenance_date' => 'date',
        'next_maintenance_date' => 'date',
    ];

    // Relationships
    public function maintenanceRecords()
    {
        return $this->hasMany(Maintenance::class);
    }

    // Scopes
    public function scopeWorking($query)
    {
        return $query->where('status', 'working');
    }

    public function scopeBroken($query)
    {
        return $query->where('status', 'broken');
    }

    public function scopeUnderMaintenance($query)
    {
        return $query->where('status', 'under_maintenance');
    }

    public function scopeByCategory($query, $category)
    {
        return $query->where('category', $category);
    }

    public function scopeWarrantyExpiring($query, $days = 30)
    {
        return $query->where('warranty_expiry_date', '<=', now()->addDays($days))
                    ->where('warranty_expiry_date', '>=', now());
    }

    public function scopeMaintenanceDue($query, $days = 7)
    {
        return $query->where('next_maintenance_date', '<=', now()->addDays($days));
    }

    // Accessors
    public function getCategoryLabelAttribute()
    {
        return match($this->category) {
            'dental_chair' => 'د دېنټل چیر',
            'x_ray_machine' => 'د X-Ray ماشین',
            'autoclave' => 'اتوکلاو',
            'handpieces' => 'هینډ پیسز',
            'light_cure' => 'لایت کيور',
            'suction_unit' => 'ساکشن یونټ',
            'compressor' => 'کمپرېسر',
            'sterilizer' => 'سټريلایزر',
            'other' => 'بل',
            default => ucfirst(str_replace('_', ' ', $this->category))
        };
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'working' => 'کاري',
            'broken' => 'خراب',
            'under_maintenance' => 'په مرمت کې',
            default => ucfirst($this->status)
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'working' => 'green',
            'broken' => 'red',
            'under_maintenance' => 'yellow',
            default => 'gray'
        };
    }

    public function getWarrantyStatusAttribute()
    {
        if (!$this->warranty_expiry_date) return 'نشته';

        return $this->warranty_expiry_date->isPast() ? 'ختم شوی' : 'فعال';
    }

    public function getDaysUntilMaintenanceAttribute()
    {
        if (!$this->next_maintenance_date) return null;

        return now()->diffInDays($this->next_maintenance_date, false);
    }

    public function getAgeInMonthsAttribute()
    {
        return $this->purchase_date->diffInMonths(now());
    }
}