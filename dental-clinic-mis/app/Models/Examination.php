<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Examination extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'appointment_id',
        'doctor_id',
        'examination_date',
        'chief_complaint',
        'complaint_duration_days',
        'dental_chart',
        'intraoral_examination',
        'extraoral_examination',
        'blood_pressure_systolic',
        'blood_pressure_diastolic',
        'body_temperature',
        'pulse_rate',
        'diagnosis',
        'treatment_plan',
        'notes',
        'next_appointment_date',
    ];

    protected $casts = [
        'examination_date' => 'datetime',
        'dental_chart' => 'array',
        'next_appointment_date' => 'date',
        'blood_pressure_systolic' => 'decimal:2',
        'blood_pressure_diastolic' => 'decimal:2',
        'body_temperature' => 'decimal:2',
    ];

    // Relationships
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function appointment()
    {
        return $this->belongsTo(Appointment::class);
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    // Scopes
    public function scopeForPatient($query, $patientId)
    {
        return $query->where('patient_id', $patientId);
    }

    public function scopeByDoctor($query, $doctorId)
    {
        return $query->where('doctor_id', $doctorId);
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('examination_date', 'desc');
    }

    // Accessors
    public function getBloodPressureAttribute()
    {
        if ($this->blood_pressure_systolic && $this->blood_pressure_diastolic) {
            return $this->blood_pressure_systolic . '/' . $this->blood_pressure_diastolic;
        }
        return null;
    }

    public function getDentalChartSummaryAttribute()
    {
        if (!$this->dental_chart) return 'نشته';

        $total = count($this->dental_chart);
        $healthy = collect($this->dental_chart)->filter(fn($tooth) => $tooth['status'] === 'healthy')->count();
        $caries = collect($this->dental_chart)->filter(fn($tooth) => $tooth['status'] === 'caries')->count();
        $missing = collect($this->dental_chart)->filter(fn($tooth) => $tooth['status'] === 'missing')->count();

        return "مجموعه: {$total}, سالم: {$healthy}, پوسیدگی: {$caries}, مفقود: {$missing}";
    }
}