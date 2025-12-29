<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Doctor extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'doctor_id',
        'gender',
        'date_of_birth',
        'address',
        'hire_date',
        'primary_specialization',
        'specializations',
        'specialization_level',
        'clinical_skills',
        'technical_skills',
        'working_days',
        'start_time',
        'end_time',
        'break_start',
        'break_end',
        'leave_days',
        'emergency_availability',
        'documents',
        'license_expiry',
        'system_settings',
        'can_edit_own_profile',
        'can_view_own_patients_only',
        'whatsapp_number',
    ];

    protected $casts = [
        'date_of_birth' => 'date',
        'hire_date' => 'date',
        'license_expiry' => 'date',
        'specializations' => 'array',
        'clinical_skills' => 'array',
        'technical_skills' => 'array',
        'working_days' => 'array',
        'leave_days' => 'array',
        'documents' => 'array',
        'system_settings' => 'array',
        'emergency_availability' => 'boolean',
        'can_edit_own_profile' => 'boolean',
        'can_view_own_patients_only' => 'boolean',
    ];

    // Relationships
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function appointments(): HasMany
    {
        return $this->hasMany(Appointment::class, 'doctor_id', 'user_id');
    }

    public function treatments(): HasMany
    {
        return $this->hasMany(Treatment::class, 'doctor_id', 'user_id');
    }

    public function prescriptions(): HasMany
    {
        return $this->hasMany(Prescription::class, 'doctor_id', 'user_id');
    }

    public function leaves(): HasMany
    {
        return $this->hasMany(DoctorLeave::class);
    }

    public function attendances(): HasMany
    {
        return $this->hasMany(DoctorAttendance::class);
    }

    public function salary(): HasOne
    {
        return $this->hasOne(DoctorSalary::class);
    }


    public function salaryBonusesDeductions(): HasMany
    {
        return $this->hasMany(SalaryBonusDeduction::class);
    }

    public function salaryCalculations(): HasMany
    {
        return $this->hasMany(SalaryCalculation::class);
    }

    public function patients(): HasManyThrough
    {
        return $this->hasManyThrough(
            Patient::class,
            Appointment::class,
            'doctor_id', // Foreign key on appointments table
            'id', // Foreign key on patients table
            'user_id', // Local key on doctors table
            'patient_id' // Local key on appointments table
        )->distinct();
    }

    // Note: TreatmentFollowUps are accessed through treatments relationship
    // Use TreatmentFollowUp::whereHas('treatment', function($q) use ($doctor) { $q->where('doctor_id', $doctor->user_id); })

    // Helper Methods
    public function getFullNameAttribute()
    {
        return $this->user->name;
    }

    public function getEmailAttribute()
    {
        return $this->user->email;
    }

    public function getPhoneAttribute()
    {
        return $this->user->phone;
    }

    public function getProfilePhotoAttribute()
    {
        return $this->user->profile_photo;
    }

    public function isAvailableOnDate($date)
    {
        $dayOfWeek = strtolower($date->format('l'));
        $workingDays = $this->working_days ?? [];

        if (!in_array($dayOfWeek, $workingDays)) {
            return false;
        }

        $leaveDays = $this->leave_days ?? [];
        return !in_array($date->toDateString(), $leaveDays);
    }

    public function getSkillLevel($skill)
    {
        $clinical = $this->clinical_skills ?? [];
        $technical = $this->technical_skills ?? [];

        return $clinical[$skill] ?? $technical[$skill] ?? null;
    }

    public function getSystemSetting($key, $default = null)
    {
        $settings = $this->system_settings ?? [];
        return $settings[$key] ?? $default;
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

    // Scopes
    public function scopeActive($query)
    {
        return $query->whereHas('user', function ($q) {
            $q->where('is_active', true);
        });
    }

    public function scopeWithSpecialization($query, $specialization)
    {
        return $query->where('primary_specialization', $specialization)
                    ->orWhereJsonContains('specializations', $specialization);
    }
}