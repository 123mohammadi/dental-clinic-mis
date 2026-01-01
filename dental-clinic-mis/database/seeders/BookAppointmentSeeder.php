<?php

namespace Database\Seeders;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use App\Models\TreatmentType;
use Illuminate\Database\Seeder;

class BookAppointmentSeeder extends Seeder
{
    public function run()
    {
        // Find or create patient
        $patient = Patient::firstOrCreate(
            ['phone' => '7763082944'],
            [
                'name' => 'John',
                'status' => 'active',
            ]
        );

        // Find doctor
        $doctor = User::where('name', 'Dr. Ahmad Khan')->where('role', 'doctor')->first();
        if (!$doctor) {
            $this->command->error('Doctor Dr. Ahmad Khan not found');
            return;
        }

        // Find treatment type
        $treatmentType = TreatmentType::where('name', 'کراؤن (Crown)')->first();
        if (!$treatmentType) {
            $this->command->error('Treatment type Crown not found');
            return;
        }

        // Check for conflicts
        $conflict = Appointment::where('doctor_id', $doctor->id)
            ->where('appointment_date', '2025-12-27')
            ->where('status', '!=', 'canceled')
            ->where(function ($query) {
                $query->whereBetween('start_time', ['05:01', '06:01'])
                      ->orWhereBetween('end_time', ['05:01', '06:01'])
                      ->orWhere(function ($q) {
                          $q->where('start_time', '<=', '05:01')
                            ->where('end_time', '>=', '06:01');
                      });
            })
            ->exists();

        if ($conflict) {
            $this->command->error('Time conflict detected for the doctor at this time');
            return;
        }

        // Create appointment
        $appointment = Appointment::create([
            'patient_id' => $patient->id,
            'doctor_id' => $doctor->id,
            'appointment_date' => '2025-12-27',
            'start_time' => '05:01',
            'end_time' => '06:01',
            'treatment_type_id' => $treatmentType->id,
            'appointment_type' => 'initial_examination',
            'notes' => '',
            'status' => 'scheduled',
        ]);

        $this->command->info('Appointment booked successfully!');
        $this->command->info('Appointment ID: ' . $appointment->id);
        $this->command->info('Patient: ' . $patient->name);
        $this->command->info('Doctor: ' . $doctor->name);
        $this->command->info('Date: 2025-12-27');
        $this->command->info('Time: 05:01 - 06:01');
        $this->command->info('Type: New Visit');
        $this->command->info('Treatment: ' . $treatmentType->name);
    }
}