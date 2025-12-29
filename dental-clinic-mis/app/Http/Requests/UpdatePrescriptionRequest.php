<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePrescriptionRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return auth()->check() && (auth()->user()->hasRole('admin') || auth()->user()->hasRole('doctor'));
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'doctor_id' => 'sometimes|exists:users,id',
            'treatment_id' => 'nullable|exists:treatments,id',
            'medications' => 'sometimes|array',
            'medications.*.name' => 'required|string|max:255',
            'medications.*.dosage' => 'required|string|max:255',
            'medications.*.frequency' => 'required|string|max:255',
            'medications.*.duration' => 'required|integer|min:1',
            'medications.*.instructions' => 'nullable|string',
            'notes' => 'nullable|string',
            'prescription_date' => 'sometimes|date',
            'status' => 'sometimes|in:active,archived,printed',
        ];
    }

    public function messages(): array
    {
        return [
            'medications.*.name.required' => 'Medicine name is required.',
            'medications.*.dosage.required' => 'Dosage is required.',
            'medications.*.frequency.required' => 'Frequency is required.',
            'medications.*.duration.required' => 'Duration is required.',
        ];
    }
}
