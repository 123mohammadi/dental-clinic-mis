<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use App\Models\TreatmentType;

class Appointment extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'patient_id',
        'doctor_id',
        'appointment_date',
        'start_time',
        'end_time',
        'duration',
        'treatment_type_id',
        'appointment_type',
        'notes',
        'status',
        'cancel_reason',
        'queue_number',
        'complaint',
        'scheduled_date',
        'scheduled_by',
        'reminder_status',
        'room_number',
        'whatsapp_reminder_status',
    ];

    protected $casts = [
        'appointment_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
    ];

    // روابط
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function treatmentType()
    {
        return $this->belongsTo(TreatmentType::class);
    }

    public function reminders()
    {
        return $this->hasMany(AppointmentReminder::class);
    }

    // Accessor for backward compatibility
    public function getAppointmentTimeAttribute()
    {
        return $this->start_time;
    }

    // Accessor for type (backward compatibility)
    public function getTypeAttribute()
    {
        return $this->appointment_type;
    }
}