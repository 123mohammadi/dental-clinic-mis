<?php

namespace App\Console\Commands;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\User;
use App\Models\TreatmentType;
use Illuminate\Console\Command;

class BookAppointment extends Command
{
    protected $signature = 'appointment:book';
    protected $description = 'Book a new appointment with given details';

    public function handle()
    {
        // Find or create patient
        $patient = Patient::where('phone', '7763082944')->first();
        if (!$patient) {
            $patient = Patient::create([
                'name' => 'John',
                'phone' => '7763082944',
                'status' => 'active',
            ]);
            $this->info('Patient created: ' . $patient->name);
        } else {
            $this->info('Patient found: ' . $patient->name);
        }

        // Find doctor
        $doctor = User::where('name', 'Dr. Ahmad Khan')->where('role', 'doctor')->first();
        if (!$doctor) {
            $this->error('Doctor Dr. Ahmad Khan not found');
            return;
        }
        $this->info('Doctor found: ' . $doctor->name);

        // Find treatment type
        $treatmentType = TreatmentType::where('name', 'کراؤن (Crown)')->first();
        if (!$treatmentType) {
            $this->error('Treatment type Crown not found');
            return;
        }
        $this->info('Treatment type found: ' . $treatmentType->name);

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
            $this->error('Time conflict detected for the doctor at this time');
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

        $this->info('Appointment booked successfully!');
        $this->info('Appointment ID: ' . $appointment->id);
        $this->info('Patient: ' . $patient->name);
        $this->info('Doctor: ' . $doctor->name);
        $this->info('Date: 2025-12-27');
        $this->info('Time: 05:01 - 06:01');
        $this->info('Type: New Visit');
        $this->info('Treatment: ' . $treatmentType->name);
    }
}