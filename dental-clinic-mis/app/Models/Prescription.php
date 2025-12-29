<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\Appointment;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'treatment_id',
        'appointment_id',
        'medications',
        'diagnosis',
        'notes',
        'doctor_notes',
        'warnings',
        'follow_up_date',
        'prescription_date',
        'status',
        'pharmacy_status',
        'dispensed_at',
        'pharmacist_notes',
        'prescription_number',
    ];

    protected $casts = [
        'medications' => 'array',
        'prescription_date' => 'date',
        'follow_up_date' => 'date',
        'dispensed_at' => 'datetime',
    ];

    // Relationships
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function treatment()
    {
        return $this->belongsTo(Treatment::class);
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeForPatient($query, $patientId)
    {
        return $query->where('patient_id', $patientId);
    }

    public function scopeByDoctor($query, $doctorId)
    {
        return $query->where('doctor_id', $doctorId);
    }
}
