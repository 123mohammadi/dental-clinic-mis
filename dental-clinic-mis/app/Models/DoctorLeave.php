<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class DoctorLeave extends Model
{
    use HasFactory;

    protected $fillable = [
        'doctor_id',
        'start_date',
        'end_date',
        'leave_type',
        'reason',
        'status',
        'approved_by',
        'approval_notes',
        'approved_at',
        'total_days',
        'request_date',
        'approval_date',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'approved_at' => 'datetime',
        'request_date' => 'date',
        'approval_date' => 'date',
    ];

    public function doctor(): BelongsTo
    {
        return $this->belongsTo(Doctor::class);
    }

    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    // Helper Methods
    public function isPending()
    {
        return $this->status === 'pending';
    }

    public function isApproved()
    {
        return $this->status === 'approved';
    }

    public function isRejected()
    {
        return $this->status === 'rejected';
    }

    public function getLeaveDays()
    {
        return $this->start_date->diffInDays($this->end_date) + 1;
    }

    public function approve($approvedBy, $notes = null)
    {
        $this->update([
            'status' => 'approved',
            'approved_by' => $approvedBy,
            'approval_notes' => $notes,
            'approval_date' => now()->toDateString(),
        ]);

        // Auto-mark attendance as leave for approved leave dates
        $this->markAttendanceAsLeave();
    }

    public function reject($approvedBy, $notes = null)
    {
        $this->update([
            'status' => 'rejected',
            'approved_by' => $approvedBy,
            'approval_notes' => $notes,
            'approval_date' => now()->toDateString(),
        ]);
    }

    private function markAttendanceAsLeave()
    {
        $period = \Carbon\CarbonPeriod::create($this->start_date, $this->end_date);

        foreach ($period as $date) {
            \App\Models\DoctorAttendance::firstOrCreate([
                'doctor_id' => $this->doctor_id,
                'date' => $date,
                'shift' => 'morning', // Default shift
            ], [
                'status' => 'leave',
                'notes' => "Leave: {$this->leave_type}",
            ]);
        }
    }

    // Scopes
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeApproved($query)
    {
        return $query->where('status', 'approved');
    }

    public function scopeRejected($query)
    {
        return $query->where('status', 'rejected');
    }
}