<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Maintenance extends Model
{
    use HasFactory;

    protected $fillable = [
        'equipment_id',
        'maintenance_date',
        'maintenance_type',
        'problem_description',
        'work_done',
        'parts_used',
        'cost',
        'technician_name',
        'company_name',
        'next_maintenance_date',
        'notes',
    ];

    protected $casts = [
        'maintenance_date' => 'date',
        'cost' => 'decimal:2',
        'next_maintenance_date' => 'date',
    ];

    // Relationships
    public function equipment()
    {
        return $this->belongsTo(Equipment::class);
    }

    // Scopes
    public function scopeByType($query, $type)
    {
        return $query->where('maintenance_type', $type);
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('maintenance_date', 'desc');
    }

    public function scopeByEquipment($query, $equipmentId)
    {
        return $query->where('equipment_id', $equipmentId);
    }

    // Accessors
    public function getMaintenanceTypeLabelAttribute()
    {
        return match($this->maintenance_type) {
            'routine' => 'معمولي',
            'repair' => 'مرمت',
            'emergency' => 'بیړني',
            default => ucfirst($this->maintenance_type)
        };
    }

    public function getCostFormattedAttribute()
    {
        return $this->cost ? number_format($this->cost, 2) . ' AFN' : 'نشته';
    }
}