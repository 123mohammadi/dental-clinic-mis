<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Complaint extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'complaint_date',
        'complaint_type',
        'description',
        'reported_by',
        'priority',
        'status',
        'resolution',
        'resolution_date',
        'resolved_by',
        'follow_up_date',
        'notes',
    ];

    protected $casts = [
        'complaint_date' => 'date',
        'resolution_date' => 'date',
        'follow_up_date' => 'date',
    ];

    // Relationships
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // Scopes
    public function scopeOpen($query)
    {
        return $query->where('status', 'open');
    }

    public function scopeResolved($query)
    {
        return $query->where('status', 'resolved');
    }

    public function scopeClosed($query)
    {
        return $query->where('status', 'closed');
    }

    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('complaint_type', $type);
    }

    public function scopeForPatient($query, $patientId)
    {
        return $query->where('patient_id', $patientId);
    }

    public function scopeOverdue($query)
    {
        return $query->where('follow_up_date', '<', now())
                    ->whereIn('status', ['open', 'investigating']);
    }

    // Accessors
    public function getComplaintTypeLabelAttribute()
    {
        return match($this->complaint_type) {
            'service' => 'خدمات',
            'staff' => 'کارکوونکي',
            'facility' => 'تاسیسات',
            'billing' => 'بیلینګ',
            'other' => 'بل',
            default => ucfirst(str_replace('_', ' ', $this->complaint_type))
        };
    }

    public function getPriorityLabelAttribute()
    {
        return match($this->priority) {
            'low' => 'کم',
            'medium' => 'منځنی',
            'high' => 'لوړ',
            'urgent' => 'بیړنی',
            default => ucfirst($this->priority)
        };
    }

    public function getPriorityColorAttribute()
    {
        return match($this->priority) {
            'low' => 'green',
            'medium' => 'yellow',
            'high' => 'orange',
            'urgent' => 'red',
            default => 'gray'
        };
    }

    public function getStatusLabelAttribute()
    {
        return match($this->status) {
            'open' => 'خلاص',
            'investigating' => 'تحقیق کې',
            'resolved' => 'حل شوی',
            'closed' => 'تړل شوی',
            default => ucfirst($this->status)
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'open' => 'red',
            'investigating' => 'yellow',
            'resolved' => 'green',
            'closed' => 'gray',
            default => 'gray'
        };
    }

    public function getDaysOpenAttribute()
    {
        if (in_array($this->status, ['resolved', 'closed'])) {
            return $this->complaint_date->diffInDays($this->resolution_date ?? now());
        }
        return $this->complaint_date->diffInDays(now());
    }

    public function getIsOverdueAttribute()
    {
        return $this->follow_up_date && $this->follow_up_date->isPast() &&
               !in_array($this->status, ['resolved', 'closed']);
    }
}