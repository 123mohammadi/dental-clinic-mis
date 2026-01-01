<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Laravel\Sanctum\HasApiTokens; // دا سطر ضروري دی – Sanctum trait

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'employee_id', 'name', 'email', 'password', 'role', 'phone', 'profile_photo', 'is_active',
        'failed_attempts', 'lockout_until', 'password_changed_at', 'force_password_change',
        'two_factor_enabled', 'two_factor_secret', 'two_factor_confirmed_at',
        'notification_preferences',
        // Staff fields
        'father_name', 'id_number', 'date_of_birth', 'address', 'alt_phone', 'specialization',
        'license_number', 'education_degree', 'experience_years', 'hire_date', 'salary',
        'salary_type', 'working_hours', 'bank_account', 'staff_status', 'additional_skills'
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'is_active' => 'boolean',
        'failed_attempts' => 'integer',
        'lockout_until' => 'datetime',
        'password_changed_at' => 'datetime',
        'force_password_change' => 'boolean',
        'two_factor_enabled' => 'boolean',
        'two_factor_confirmed_at' => 'datetime',
        'notification_preferences' => 'array',
        'date_of_birth' => 'date',
        'hire_date' => 'date',
        'working_hours' => 'array',
        'bank_account' => 'array',
        'additional_skills' => 'array',
    ];

    // Relationships
    public function doctor()
    {
        return $this->hasOne(Doctor::class);
    }

    public function appointmentsAsDoctor()
    {
        return $this->hasMany(Appointment::class, 'doctor_id');
    }

    public function treatments()
    {
        return $this->hasMany(Treatment::class, 'doctor_id');
    }

    public function doctorAttendances()
    {
        return $this->hasManyThrough(DoctorAttendance::class, Doctor::class, 'user_id', 'doctor_id', 'id', 'id');
    }

    // Helper Methods
    public function isAdmin()
    {
        return $this->role === 'admin';
    }

    public function isDoctor()
    {
        return $this->role === 'doctor';
    }

    public function isReceptionist()
    {
        return $this->role === 'receptionist';
    }

    public function isPharmacist()
    {
        return $this->role === 'pharmacist';
    }

    public function isNurse()
    {
        return $this->role === 'nurse';
    }

    public function isManager()
    {
        return $this->role === 'manager';
    }

    public function isTechnician()
    {
        return $this->role === 'technician';
    }

    public function isCleaner()
    {
        return $this->role === 'cleaner';
    }

    public function scopeDoctors($query)
    {
        return $query->where('role', 'doctor')->where('is_active', true);
    }

    // Security Methods
    public function isLockedOut()
    {
        return $this->lockout_until && now()->lessThan($this->lockout_until);
    }

    public function incrementFailedAttempts()
    {
        $this->increment('failed_attempts');
        if ($this->failed_attempts >= 5) {
            $this->lockout_until = now()->addMinutes(15);
            $this->save();
        }
    }

    public function resetFailedAttempts()
    {
        $this->update(['failed_attempts' => 0, 'lockout_until' => null]);
    }

    public function requiresPasswordChange()
    {
        // Patients and admins don't require password change
        if ($this->role === 'patient' || $this->role === 'admin') {
            return false;
        }
        return $this->force_password_change || !$this->password_changed_at;
    }

    public function generateTwoFactorCode()
    {
        $code = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);
        $this->update(['two_factor_secret' => $code]);
        return $code;
    }

    public function verifyTwoFactorCode(string $code): bool
    {
        return $this->two_factor_secret === $code;
    }

    public function clearTwoFactorCode()
    {
        $this->update(['two_factor_secret' => null]);
    }

    public function getNotificationPreference(string $type): bool
    {
        $preferences = $this->notification_preferences ?? [];
        return $preferences[$type] ?? true; // Default to true if not set
    }

    public function setNotificationPreference(string $type, bool $enabled)
    {
        $preferences = $this->notification_preferences ?? [];
        $preferences[$type] = $enabled;
        $this->update(['notification_preferences' => $preferences]);
    }

    public function shouldReceiveNotification(string $type): bool
    {
        return $this->getNotificationPreference($type);
    }
}