<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LabTest extends Model
{
    use HasFactory;

    protected $fillable = [
        'patient_id',
        'doctor_id',
        'treatment_id',
        'test_type',
        'test_subtype',
        'test_date',
        'scan_location',
        'results',
        'report_details',
        'images',
        'cost',
        'technician_name',
        'report_date',
        'notes',
    ];

    protected $casts = [
        'test_date' => 'datetime',
        'report_date' => 'datetime',
        'images' => 'array',
        'cost' => 'decimal:2',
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
    public function scopeForPatient($query, $patientId)
    {
        return $query->where('patient_id', $patientId);
    }

    public function scopeByDoctor($query, $doctorId)
    {
        return $query->where('doctor_id', $doctorId);
    }

    public function scopeByType($query, $type)
    {
        return $query->where('test_type', $type);
    }

    public function scopeRecent($query)
    {
        return $query->orderBy('test_date', 'desc');
    }

    // Accessors
    public function getTestTypeLabelAttribute()
    {
        return match($this->test_type) {
            'x_ray' => 'X-Ray',
            'ct_scan' => 'CT Scan',
            'mri' => 'MRI',
            'opg' => 'OPG',
            'cephalometric' => 'Cephalometric',
            'blood_test' => 'د وینې ټیسټونه',
            'biopsy' => 'Biopsy',
            default => ucfirst(str_replace('_', ' ', $this->test_type))
        };
    }

    public function getSubtypeLabelAttribute()
    {
        if (!$this->test_subtype) return null;

        return match($this->test_subtype) {
            'periapical' => 'Periapical',
            'bitewing' => 'Bitewing',
            'panoramic' => 'Panoramic',
            default => ucfirst($this->test_subtype)
        };
    }

    public function getImagesArrayAttribute()
    {
        return $this->images ?? [];
    }
}