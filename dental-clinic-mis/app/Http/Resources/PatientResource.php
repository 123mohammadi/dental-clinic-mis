<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PatientResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'patient_id' => $this->patient_id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'date_of_birth' => $this->date_of_birth,
            'gender' => $this->gender,
            'address' => $this->address,
            'emergency_contact' => $this->emergency_contact,
            'medical_history' => $this->medical_history,
            'allergies' => $this->allergies,
            'blood_type' => $this->blood_type,
            'insurance_provider' => $this->insurance_provider,
            'insurance_number' => $this->insurance_number,
            'profile_image' => $this->profile_image ? asset('storage/' . $this->profile_image) : null,
            'qr_code' => $this->qr_code ? asset('storage/' . $this->qr_code) : null,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}