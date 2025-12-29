<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Patient;

class GeneratePatientIdsSeeder extends Seeder
{
    public function run(): void
    {
        Patient::whereNull('patient_id')->each(function ($patient) {
            $patient->update(['patient_id' => $patient->generatePatientId()]);
        });
    }
}