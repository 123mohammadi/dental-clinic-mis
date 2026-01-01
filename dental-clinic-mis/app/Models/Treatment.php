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
        'treatment_time',
        'nurse_id',
        'tooth_number',
        'tooth_surface',
        'procedure_type',
        'materials_used',
        'anesthesia_type',
        'duration_minutes',
        'notes',
        'medications',
        'images',
        'before_photos',
        'after_photos',
        'follow_up_date',
        'cost',
        'discount',
        'net_cost',
        'result',
        'status',
    ];

    protected $casts = [
        'images' => 'array',
        'before_photos' => 'array',
        'after_photos' => 'array',
        'materials_used' => 'array',
        'follow_up_date' => 'date',
        'treatment_date' => 'date',
        'treatment_time' => 'datetime',
        'cost' => 'decimal:2',
        'discount' => 'decimal:2',
        'net_cost' => 'decimal:2',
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

    public function nurse()
    {
        return $this->belongsTo(User::class, 'nurse_id');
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

    public function scopeStarted($query)
    {
        return $query->where('status', 'started');
    }

    public function scopeOngoing($query)
    {
        return $query->where('status', 'ongoing');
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
            'started' => 'yellow',
            'ongoing' => 'blue',
            default => 'gray'
        };
    }

    public function getProcedureTypeLabelAttribute()
    {
        return match($this->procedure_type) {
            'filling' => 'ډکول (Filling)',
            'extraction' => 'استخراج (Extraction)',
            'root_canal' => 'RCT (Root Canal Treatment)',
            'scaling_polishing' => 'پاکول (Scaling & Polishing)',
            'crown_bridge' => 'کراون او بریج (Crown & Bridge)',
            'denture' => 'مصنوعي غاښونه (Denture)',
            'implant' => 'د غاښونو کښت (Implant)',
            'orthodontic' => 'د غاښونو سمول (Orthodontic)',
            'surgery' => 'جراحي (Surgery)',
            'bleaching' => 'سپینول (Bleaching)',
            'emergency' => 'اضطراري درملنه (Emergency Treatment)',
            default => ucfirst($this->procedure_type)
        };
    }
}