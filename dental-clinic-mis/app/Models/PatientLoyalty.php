<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PatientLoyalty extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'points',
        'level',
        'expiry_date',
    ];

    protected $casts = [
        'expiry_date' => 'date',
        'points' => 'integer',
    ];

    // Relationships
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('expiry_date', '>', now());
    }

    public function scopeExpired($query)
    {
        return $query->where('expiry_date', '<=', now());
    }

    public function scopeByLevel($query, $level)
    {
        return $query->where('level', $level);
    }

    // Accessors
    public function getIsExpiredAttribute()
    {
        return $this->expiry_date && $this->expiry_date->isPast();
    }

    // Methods
    public function isActive()
    {
        return !$this->isExpired;
    }

    // Methods
    public static function enrollPatient($patientId, $initialPoints = 0)
    {
        $loyalty = self::where('patient_id', $patientId)->first();

        if (!$loyalty) {
            $loyalty = self::create([
                'patient_id' => $patientId,
                'points' => $initialPoints,
                'level' => 'Bronze',
                'expiry_date' => now()->addYear(), // Default 1 year expiry
            ]);
        }

        return $loyalty;
    }

    public function addPoints($points)
    {
        $this->increment('points', $points);
        $this->updateLevel();
    }

    public function deductPoints($points)
    {
        $this->decrement('points', $points);
        $this->updateLevel();
    }

    public function updateLevel()
    {
        // Simple level calculation based on points
        if ($this->points >= 1000) {
            $this->level = 'Platinum';
        } elseif ($this->points >= 500) {
            $this->level = 'Gold';
        } elseif ($this->points >= 100) {
            $this->level = 'Silver';
        } else {
            $this->level = 'Bronze';
        }
        $this->save();
    }
}