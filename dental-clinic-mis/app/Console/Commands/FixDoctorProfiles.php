<?php

namespace App\Console\Commands;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Console\Command;

class FixDoctorProfiles extends Command
{
    protected $signature = 'doctors:fix-profiles';
    protected $description = 'Create missing Doctor profiles for users with doctor role';

    public function handle()
    {
        $doctorUsers = User::where('role', 'doctor')->whereDoesntHave('doctor')->get();

        if ($doctorUsers->isEmpty()) {
            $this->info('No doctor users missing profiles.');
            return;
        }

        $this->info("Found {$doctorUsers->count()} doctor users without profiles. Creating profiles...");

        foreach ($doctorUsers as $user) {
            $doctorId = 'DOC-' . str_pad($user->id, 4, '0', STR_PAD_LEFT);

            Doctor::create([
                'user_id' => $user->id,
                'doctor_id' => $doctorId,
                'gender' => 'male', // Default
                'date_of_birth' => '1990-01-01', // Default
                'address' => 'Default Address',
                'hire_date' => now()->format('Y-m-d'),
                'primary_specialization' => 'general_dentist',
                'specializations' => ['general_dentist'],
                'specialization_level' => 'junior',
                'working_days' => ['monday', 'tuesday', 'wednesday', 'thursday', 'friday'],
                'start_time' => '09:00',
                'end_time' => '17:00',
                'can_edit_own_profile' => true,
                'can_view_own_patients_only' => false,
            ]);

            $this->info("Created profile for doctor: {$user->name} ({$user->email})");
        }

        $this->info('All doctor profiles created successfully.');
    }
}