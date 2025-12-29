<?php

namespace Database\Seeders;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DoctorSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Ahmad doctor
        $user = User::create([
            'name' => 'Ahmad',
            'email' => 'ahmad@clinic.com',
            'password' => Hash::make('password'),
            'phone' => '+93 70 123 4567',
            'role' => 'doctor',
            'is_active' => true,
        ]);

        // Create doctor profile
        Doctor::create([
            'user_id' => $user->id,
            'doctor_id' => 'DOC-0005',
            'gender' => 'male',
            'date_of_birth' => '1985-05-15',
            'address' => 'Kabul, Afghanistan',
            'hire_date' => '2015-01-01',
            'primary_specialization' => 'general_dentist',
            'specializations' => ['general_dentist'],
            'specialization_level' => 'senior',
            'clinical_skills' => [
                'root_canal' => 'expert',
                'scaling_polishing' => 'expert',
                'extraction' => 'intermediate',
                'implants' => 'beginner',
            ],
            'technical_skills' => [
                'digital_xray' => 'expert',
                'cad_cam' => 'intermediate',
            ],
            'working_days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'],
            'start_time' => '08:00',
            'end_time' => '17:00',
            'break_start' => '12:00',
            'break_end' => '13:00',
            'emergency_availability' => true,
            'license_expiry' => '2025-12-31',
            'system_settings' => [
                'notification_appointments' => true,
                'notification_followups' => true,
                'appointment_limit' => 20,
            ],
            'can_edit_own_profile' => true,
            'can_view_own_patients_only' => false,
            'whatsapp_number' => '+93701234567',
        ]);

        // Create Ismatullah doctor
        $user2 = User::create([
            'name' => 'عصمت الله',
            'email' => 'ismatullah@clinic.com',
            'password' => Hash::make('password'),
            'phone' => '+93 70 987 6543',
            'role' => 'doctor',
            'is_active' => true,
        ]);

        Doctor::create([
            'user_id' => $user2->id,
            'doctor_id' => 'DOC-0002',
            'gender' => 'male',
            'date_of_birth' => '1990-03-20',
            'address' => 'Herat, Afghanistan',
            'hire_date' => '2018-06-01',
            'primary_specialization' => 'orthodontist',
            'specializations' => ['orthodontist', 'pediatric_dentist'],
            'specialization_level' => 'consultant',
            'clinical_skills' => [
                'root_canal' => 'intermediate',
                'scaling_polishing' => 'expert',
                'extraction' => 'expert',
                'implants' => 'intermediate',
            ],
            'technical_skills' => [
                'digital_xray' => 'expert',
                'cad_cam' => 'expert',
            ],
            'working_days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'saturday'],
            'start_time' => '09:00',
            'end_time' => '16:00',
            'break_start' => '12:30',
            'break_end' => '13:30',
            'emergency_availability' => false,
            'license_expiry' => '2026-06-30',
            'system_settings' => [
                'notification_appointments' => true,
                'notification_followups' => true,
                'appointment_limit' => 15,
            ],
            'can_edit_own_profile' => true,
            'can_view_own_patients_only' => true,
            'whatsapp_number' => '+93709876543',
        ]);
    }
}