<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StorePatientRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true; // هر څوک چې role لري کولی شي
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'father_name' => 'nullable|string|max:255',
            'date_of_birth' => 'nullable|date|before:today',
            'nationality' => 'nullable|string|max:100',
            'email' => 'required|email|unique:patients,email',
            'phone' => 'required|string|max:20|unique:patients,phone',
            'alt_phone' => 'nullable|string|max:20',
            'id_number' => 'nullable|string|max:50',
            'file_number' => 'nullable|string|max:50',
            'emergency_phone' => 'nullable|string|max:20',
            'address' => 'nullable|string|max:500',
            'province' => 'nullable|string|max:100',
            'city' => 'nullable|string|max:100',
            'district' => 'nullable|string|max:100',
            'gender' => 'nullable|in:male,female,other',
            'blood_type' => 'nullable|in:A+,A-,B+,B-,O+,O-,AB+,AB-',
            'dental_history' => 'nullable|string|max:2000',
            'allergies' => 'nullable|string|max:1000',
            'chronic_diseases' => 'nullable|string|max:1000',
            'emergency_contact' => 'nullable|string|max:255',
            'whatsapp_number' => 'nullable|string|max:20|regex:/^[0-9+\-\s()]+$/',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'status' => 'nullable|in:active,inactive',
            // EHR Fields
            'emergency_contact_relationship' => 'nullable|string|max:100',
            'emergency_contact_address' => 'nullable|string|max:500',
            'current_medications' => 'nullable|string|max:2000',
            'medical_conditions' => 'nullable|string|max:2000',
            'treatment_notes' => 'nullable|string|max:5000',
            'treatment_plan' => 'nullable|string|max:5000',
            'family_medical_history' => 'nullable|string|max:2000',
            'insurance_info' => 'nullable|string|max:2000',
            'dental_photos' => 'nullable|array',
            'dental_photos.*' => 'image|mimes:jpeg,png,jpg|max:5120',
            'xray_records' => 'nullable|array',
            'xray_records.*' => 'mimes:jpeg,png,jpg,pdf|max:10240',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'name.required' => 'نوم ضروری دی.',
            'email.required' => 'ایمیل ضروری دی.',
            'email.email' => 'ایمیل باید معتبر فارمت ولري.',
            'email.unique' => 'دا ایمیل مخکې ثبت شوی دی.',
            'phone.required' => 'د تماس شمېره ضروری ده.',
            'phone.unique' => 'دا تماس شمېره مخکې ثبت شوې ده.',
            'date_of_birth.before' => 'د زېږون نېټه باید د نن څخه مخکې وي.',
            'profile_photo.image' => 'پروفایل عکس باید عکس وي.',
            'profile_photo.mimes' => 'پروفایل عکس باید jpeg، png یا jpg فارمت ولري.',
            'profile_photo.max' => 'پروفایل عکس باید له ۲MB څخه کم وي.',
        ];
    }
}