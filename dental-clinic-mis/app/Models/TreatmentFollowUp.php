<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TreatmentFollowUp extends Model
{
    use HasFactory;

    protected $fillable = [
        'treatment_id',
        'follow_up_type',
        'scheduled_at',
        'completed_at',
        'status',
        'notes',
    ];

    protected $casts = [
        'scheduled_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    // Relationships
    public function treatment()
    {
        return $this->belongsTo(Treatment::class);
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->whereNull('completed_at');
    }

    public function scopeCompleted($query)
    {
        return $query->whereNotNull('completed_at');
    }

    // Accessors
    public function getIsCompletedAttribute()
    {
        return !is_null($this->completed_at);
    }

    public function getStatusAttribute()
    {
        if (!is_null($this->completed_at)) {
            return 'completed';
        }
        return $this->attributes['status'] ?? 'pending';
    }

    public function setStatusAttribute($value)
    {
        $this->attributes['status'] = $value;
        if ($value === 'completed') {
            $this->completed_at = now();
        } elseif ($value === 'pending') {
            $this->completed_at = null;
        }
    }
}