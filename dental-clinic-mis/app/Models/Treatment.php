<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Treatment extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'appointment_id',
        'treatment_type_id',
        'doctor_id',
        'treatment_date',
        'procedure_type',
        'notes',
        'medications',
        'images',
        'follow_up_date',
        'cost',
        'status',
    ];

    protected $casts = [
        'images' => 'array',
        'follow_up_date' => 'date',
        'treatment_date' => 'date',
        'cost' => 'decimal:2',
    ];

    // روابط
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function treatmentType()
    {
        return $this->belongsTo(TreatmentType::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function followUps()
    {
        return $this->hasMany(TreatmentFollowUp::class);
    }

    public function reviews()
    {
        return $this->hasManyThrough(PatientReview::class, Patient::class);
    }

    public function prescription()
    {
        return $this->hasOne(Prescription::class);
    }

    public function billing()
    {
        return $this->belongsTo(Billing::class);
    }

    // Scopes
    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }

    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    public function scopeFollowUp($query)
    {
        return $query->where('status', 'follow_up');
    }

    public function scopeForPatient($query, $patientId)
    {
        return $query->where('patient_id', $patientId);
    }

    public function scopeByDoctor($query, $doctorId)
    {
        return $query->where('doctor_id', $doctorId);
    }

    // Accessors
    public function getImagesArrayAttribute()
    {
        return $this->images ?? [];
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'completed' => 'green',
            'pending' => 'yellow',
            'follow_up' => 'blue',
            default => 'gray'
        };
    }

    public function getProcedureTypeLabelAttribute()
    {
        return match($this->procedure_type) {
            'cleaning' => 'تمیزکاری',
            'filling' => 'برکاری',
            'extraction' => 'وښکول',
            'root_canal' => 'ریشه پاکول',
            'orthodontics' => 'ارتودانټکس',
            'custom' => 'دودیز پروسیجر',
            default => ucfirst($this->procedure_type)
        };
    }
}