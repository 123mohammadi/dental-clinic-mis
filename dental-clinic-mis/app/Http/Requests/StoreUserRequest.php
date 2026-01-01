<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class StoreUserRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->role === 'admin';
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'employee_id' => 'nullable|string|max:50|unique:users',
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'phone' => 'nullable|string|max:20',
            'alt_phone' => 'nullable|string|max:20',
            'role' => 'required|in:admin,doctor,nurse,receptionist,manager,technician,cleaner,pharmacist,patient',
            'is_active' => 'boolean',
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()->symbols()],
            // Staff fields
            'father_name' => 'nullable|string|max:255',
            'id_number' => 'nullable|string|max:50',
            'date_of_birth' => 'nullable|date',
            'address' => 'nullable|string',
            'specialization' => 'nullable|string|max:255',
            'license_number' => 'nullable|string|max:50',
            'education_degree' => 'nullable|string|max:255',
            'experience_years' => 'nullable|integer|min:0',
            'hire_date' => 'nullable|date',
            'salary' => 'nullable|numeric|min:0',
            'salary_type' => 'nullable|in:monthly,daily,hourly',
            'working_hours' => 'nullable|json',
            'bank_account' => 'nullable|json',
            'staff_status' => 'nullable|in:active,inactive,leave',
            'additional_skills' => 'nullable|json',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'employee_id.unique' => 'Employee ID must be unique.',
            'name.required' => 'Name is required.',
            'email.required' => 'Email is required.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email is already registered.',
            'role.required' => 'Role is required.',
            'role.in' => 'Invalid role selected.',
            'password.required' => 'Password is required.',
            'password.confirmed' => 'Password confirmation does not match.',
            'password.min' => 'Password must be at least 8 characters.',
            'date_of_birth.date' => 'Please enter a valid date of birth.',
            'hire_date.date' => 'Please enter a valid hire date.',
            'salary.numeric' => 'Salary must be a number.',
            'experience_years.integer' => 'Experience years must be a number.',
        ];
    }
}