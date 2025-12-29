<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateDoctorRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     */
    public function rules(): array
    {
        $doctor = $this->route('doctor');

        return [
            // User fields
            'name' => 'sometimes|required|string|max:255',
            'email' => 'sometimes|required|email|unique:users,email,' . $doctor->user_id,
            'password' => 'nullable|string|min:8|confirmed',
            'phone' => 'nullable|string|max:20',
            'profile_photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',

            // Doctor fields
            'gender' => 'nullable|in:male,female,other',
            'date_of_birth' => 'nullable|date|before:today',
            'address' => 'nullable|string|max:500',
            'hire_date' => 'nullable|date|before_or_equal:today',

            'primary_specialization' => 'nullable|string|max:255',
            'specializations' => 'nullable|array',
            'specializations.*' => 'string|max:255',
            'specialization_level' => 'nullable|in:junior,senior,consultant',

            'clinical_skills' => 'nullable|array',
            'technical_skills' => 'nullable|array',

            'working_days' => 'nullable|array',
            'working_days.*' => 'in:monday,tuesday,wednesday,thursday,friday,saturday,sunday',
            'start_time' => 'nullable|date_format:H:i',
            'end_time' => 'nullable|date_format:H:i|after:start_time',
            'break_start' => 'nullable|date_format:H:i',
            'break_end' => 'nullable|date_format:H:i',
            'leave_days' => 'nullable|array',
            'leave_days.*' => 'date',
            'emergency_availability' => 'boolean',

            'license_expiry' => 'nullable|date|after:today',

            'system_settings' => 'nullable|array',
            'can_edit_own_profile' => 'boolean',
            'can_view_own_patients_only' => 'boolean',
            'whatsapp_number' => 'nullable|string|max:20|regex:/^[0-9+\-\s()]+$/',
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
            'password.min' => 'پاسورډ باید لږ تر لږه ۸ کرکټر ولري.',
            'password.confirmed' => 'پاسورډ تایید نه دی.',
            'date_of_birth.before' => 'د زېږون نېټه باید د نن څخه مخکې وي.',
            'hire_date.before_or_equal' => 'د ګمارنې نېټه باید د نن یا مخکې وي.',
            'end_time.after' => 'د پای وخت باید د پیل وخت څخه وروسته وي.',
            'license_expiry.after' => 'د جواز ختمېدو نېټه باید د نن څخه وروسته وي.',
            'profile_photo.image' => 'پروفایل عکس باید عکس وي.',
            'profile_photo.mimes' => 'پروفایل عکس باید jpeg، png یا jpg فارمت ولري.',
            'profile_photo.max' => 'پروفایل عکس باید له ۲MB څخه کم وي.',
        ];
    }
}