<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'name', 'age', 'date_of_birth', 'email', 'phone', 'address', 'gender', 'blood_type',
        'dental_history', 'allergies', 'chronic_diseases', 'emergency_contact', 'emergency_phone',
        'whatsapp_number', 'profile_photo', 'patient_id', 'status', 'qr_code', 'documents',
        // EHR Fields
        'current_medications', 'medical_conditions', 'dental_photos', 'xray_records',
        'treatment_notes', 'treatment_plan', 'emergency_contact_relationship', 'emergency_contact_address',
        // New fields
        'file_number', 'father_name', 'nationality', 'id_number', 'province', 'city', 'district',
        'alt_phone', 'family_medical_history', 'insurance_info'
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'documents' => 'array',
        // EHR JSON fields
        'current_medications' => 'array',
        'medical_conditions' => 'array',
        'dental_photos' => 'array',
        'xray_records' => 'array',
        'insurance_info' => 'array',
    ];

    // Relationships
    public function appointments()
    {
        return $this->hasMany(Appointment::class);
    }

    public function treatments()
    {
        return $this->hasMany(Treatment::class);
    }

    public function billings()
    {
        return $this->hasMany(Billing::class);
    }

    public function prescriptions()
    {
        return $this->hasMany(Prescription::class);
    }

    public function appointmentReminders()
    {
        return $this->hasManyThrough(AppointmentReminder::class, Appointment::class);
    }

    public function reviews()
    {
        return $this->hasMany(PatientReview::class);
    }

    public function loyalty()
    {
        return $this->hasOne(PatientLoyalty::class);
    }

    public function healthMessages()
    {
        return $this->hasMany(HealthMessage::class);
    }

    // Accessors
    public function getAgeAttribute()
    {
        return $this->date_of_birth ? $this->date_of_birth->age : $this->attributes['age'] ?? null;
    }

    public function getFullNameAttribute()
    {
        return $this->name;
    }

    // Mutators
    public function setDateOfBirthAttribute($value)
    {
        $this->attributes['date_of_birth'] = $value;
        if ($value) {
            $this->attributes['age'] = \Carbon\Carbon::parse($value)->age;
        }
    }

    // Helper Methods
    public function totalAppointments()
    {
        return $this->appointments()->count();
    }

    public function totalBilled()
    {
        return $this->billings()->sum('total');
    }

    public function generatePatientId()
    {
        return 'PT' . str_pad($this->id, 6, '0', STR_PAD_LEFT);
    }

    public function generateQrCode()
    {
        // Generate QR code path or data
        return 'qr_' . $this->patient_id . '.svg';
    }

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeSearch($query, $search)
    {
        return $query->where(function($q) use ($search) {
            $q->where('name', 'like', "%{$search}%")
              ->orWhere('patient_id', 'like', "%{$search}%")
              ->orWhere('phone', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    public function scopeFilterByGender($query, $gender)
    {
        return $query->where('gender', $gender);
    }

    public function scopeFilterByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    public function getWhatsAppUrl()
    {
        if (!$this->whatsapp_number) {
            return null;
        }

        // Clean the phone number (remove spaces, dashes, etc.)
        $cleanNumber = preg_replace('/[^\d]/', '', $this->whatsapp_number);

        // Add country code if not present (assuming Afghanistan +93)
        if (!str_starts_with($cleanNumber, '93') && !str_starts_with($cleanNumber, '+93')) {
            $cleanNumber = '93' . $cleanNumber;
        }

        // Remove + if present
        $cleanNumber = ltrim($cleanNumber, '+');

        return "https://wa.me/{$cleanNumber}";
    }

    public function hasIncompleteTreatments()
    {
        return $this->treatments()->where('status', '!=', 'completed')->exists();
    }

    public function getIncompleteTreatments()
    {
        return $this->treatments()->where('status', '!=', 'completed')->get();
    }
}