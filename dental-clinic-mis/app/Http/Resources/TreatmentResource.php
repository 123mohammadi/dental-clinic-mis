<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TreatmentResource extends JsonResource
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
            'patient' => new PatientResource($this->whenLoaded('patient')),
            'doctor' => new UserResource($this->whenLoaded('doctor')),
            'treatment_type' => $this->whenLoaded('treatmentType'),
            'treatment_date' => $this->treatment_date,
            'description' => $this->description,
            'cost' => $this->cost,
            'notes' => $this->notes,
            'prescription' => $this->whenLoaded('prescription'),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}