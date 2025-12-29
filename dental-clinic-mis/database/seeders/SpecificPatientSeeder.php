<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Patient;
use Illuminate\Support\Facades\DB;

class SpecificPatientSeeder extends Seeder
{
    public function run(): void
    {
        // Insert patient with specific id to get PT000005
        DB::table('patients')->insert([
            'id' => 5,
            'name' => 'خان نوی',
            'age' => 10,
            'email' => 'new8833@gmail.com',
            'phone' => '0993330999',
            'gender' => 'male',
            'status' => 'active',
            'profile_photo' => null,
            'patient_id' => 'PT000005',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}