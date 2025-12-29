<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Carbon\Carbon;

class DoctorAttendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'date',
        'shift',
        'check_in',
        'check_out',
        'total_hours',
        'overtime_hours',
        'status',
        'late_minutes',
        'clinic_id',
        'department',
        'approved_by',
        'locked_at',
        'notes',
        'created_by',
        'updated_by',
    ];

    protected $casts = [
        'date' => 'date',
        'check_in' => 'datetime',
        'check_out' => 'datetime',
        'locked_at' => 'datetime',
        'total_hours' => 'decimal:2',
        'overtime_hours' => 'decimal:2',
    ];

    // Relationships
    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    // public function clinic(): BelongsTo
    // {
    //     return $this->belongsTo(Clinic::class);
    // }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function createdBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'updated_by');
    }

    // Helper Methods
    public function getWorkingHoursAttribute()
    {
        if (!$this->check_in || !$this->check_out) {
            return 0;
        }

        // Handle both string and datetime formats
        $checkIn = is_string($this->check_in) 
            ? Carbon::parse($this->date->format('Y-m-d') . ' ' . $this->check_in)
            : $this->check_in;
            
        $checkOut = is_string($this->check_out)
            ? Carbon::parse($this->date->format('Y-m-d') . ' ' . $this->check_out)
            : $this->check_out;

        return $checkIn->diffInHours($checkOut);
    }

    public function isLate()
    {
        if (!$this->check_in) return false;

        $expectedTime = $this->doctor->start_time ?? '09:00';
        
        // Handle both string and datetime formats
        if (is_string($this->check_in)) {
            $checkInTime = $this->check_in;
        } else {
            $checkInTime = $this->check_in->format('H:i');
        }

        return strtotime($checkInTime) > strtotime($expectedTime);
    }

    public function calculateLateMinutes()
    {
        if (!$this->isLate()) return 0;

        $expectedTime = $this->doctor->start_time ?? '09:00';
        
        // Handle both string and datetime formats
        if (is_string($this->check_in)) {
            $checkInTime = $this->check_in;
        } else {
            $checkInTime = $this->check_in->format('H:i');
        }

        $expected = strtotime($expectedTime);
        $actual = strtotime($checkInTime);

        return round(($actual - $expected) / 60);
    }

    // Scopes
    public function scopeForDoctor($query, $doctorId)
    {
        return $query->where('doctor_id', $doctorId);
    }

    public function scopeForDate($query, $date)
    {
        return $query->where('date', $date);
    }

    public function scopeForMonth($query, $year, $month)
    {
        return $query->whereYear('date', $year)->whereMonth('date', $month);
    }

    public function scopePresent($query)
    {
        return $query->where('status', 'present');
    }

    public function scopeAbsent($query)
    {
        return $query->where('status', 'absent');
    }

    // Enhanced Methods
    public function getShiftStartTime()
    {
        return match($this->shift) {
            'morning' => '09:00',
            'evening' => '14:00',
            'night' => '21:00',
            default => '09:00',
        };
    }

    public function getShiftEndTime()
    {
        return match($this->shift) {
            'morning' => '17:00',
            'evening' => '22:00',
            'night' => '05:00',
            default => '17:00',
        };
    }

    public function calculateTotalHours()
    {
        if (!$this->check_in || !$this->check_out) {
            return 0;
        }

        $hours = $this->check_in->diffInHours($this->check_out, false);
        return max(0, $hours);
    }

    public function calculateOvertimeHours()
    {
        $totalHours = $this->calculateTotalHours();
        $standardHours = 8; // Standard working hours per shift

        return max(0, $totalHours - $standardHours);
    }

    public function isEarlyDeparture()
    {
        if (!$this->check_out) return false;

        $expectedEnd = $this->getShiftEndTime();
        $checkOutTime = $this->check_out->format('H:i');

        return strtotime($checkOutTime) < strtotime($expectedEnd);
    }

    public function getEarlyDepartureMinutes()
    {
        if (!$this->isEarlyDeparture()) return 0;

        $expectedEnd = $this->getShiftEndTime();
        $checkOutTime = $this->check_out->format('H:i');

        $expected = strtotime($expectedEnd);
        $actual = strtotime($checkOutTime);

        return round(($expected - $actual) / 60);
    }

    public function isLocked()
    {
        return $this->locked_at !== null;
    }

    public function canBeModified()
    {
        return !$this->isLocked();
    }

    // Auto-calculate and update hours
    public function updateCalculatedFields()
    {
        $this->total_hours = $this->calculateTotalHours();
        $this->overtime_hours = $this->calculateOvertimeHours();
        $this->late_minutes = $this->calculateLateMinutes();
        $this->save();
    }

    // Boot method for auto-calculation
    protected static function boot()
    {
        parent::boot();

        static::saving(function ($attendance) {
            if ($attendance->check_in && $attendance->check_out) {
                $attendance->total_hours = $attendance->calculateTotalHours();
                $attendance->overtime_hours = $attendance->calculateOvertimeHours();
            }
        });
    }
}