<?php

namespace Database\Seeders;

use App\Models\Treatment;
use App\Models\Patient;
use App\Models\User;
use App\Models\TreatmentType;
use Illuminate\Database\Seeder;

class TreatmentSeeder extends Seeder
{
    public function run()
    {
        // Find or create patient
        $patient = Patient::firstOrCreate(
            ['phone' => '1234567890'],
            [
                'name' => 'Test Patient',
                'status' => 'active',
            ]
        );

        // Find doctor
        $doctor = User::where('role', 'doctor')->first();
        if (!$doctor) {
            $doctor = User::firstOrCreate(
                ['email' => 'doctor@example.com'],
                [
                    'name' => 'Dr. Test',
                    'password' => bcrypt('password'),
                    'role' => 'doctor',
                ]
            );
        }

        // Find treatment type
        $treatmentType = TreatmentType::first();
        if (!$treatmentType) {
            $treatmentType = TreatmentType::firstOrCreate(
                ['name' => 'Test Treatment'],
                [
                    'description' => 'Test treatment type',
                    'cost' => 100,
                ]
            );
        }

        // Create treatment
        Treatment::firstOrCreate(
            ['id' => 2], // Force ID 2
            [
                'patient_id' => $patient->id,
                'treatment_type_id' => $treatmentType->id,
                'doctor_id' => $doctor->id,
                'treatment_date' => now(),
                'procedure_type' => 'cleaning',
                'notes' => 'Test treatment notes',
                'status' => 'pending',
                'cost' => 50,
            ]
        );

        $this->command->info('Treatment with ID 2 created successfully!');
    }
}