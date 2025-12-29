<?php

namespace Database\Seeders;

use App\Models\Patient;
use App\Models\PatientLoyalty;
use Illuminate\Database\Seeder;

class PatientLoyaltySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $patients = Patient::all();

        foreach ($patients as $patient) {
            // Check if patient already has loyalty
            if (!$patient->loyalty) {
                // Calculate points based on number of treatments or random
                $treatmentsCount = $patient->treatments()->count();
                $points = $treatmentsCount * 10; // 10 points per treatment

                PatientLoyalty::enrollPatient($patient->id, $points);
            }
        }
    }
}