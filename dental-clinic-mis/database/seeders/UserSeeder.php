<?php
namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@dentalclinic.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'phone' => '+93700000001',
                'is_active' => true,
            ]
        );
        $admin->assignRole('admin');

        $doctor = User::updateOrCreate(
            ['email' => 'doctor@dentalclinic.com'],
            [
                'name' => 'Dr. Ahmad Khan',
                'password' => Hash::make('password'),
                'role' => 'doctor',
                'phone' => '+93700000002',
                'is_active' => true,
            ]
        );
        $doctor->assignRole('doctor');

        $receptionist = User::updateOrCreate(
            ['email' => 'receptionist@dentalclinic.com'],
            [
                'name' => 'Receptionist Sara',
                'password' => Hash::make('password'),
                'role' => 'receptionist',
                'phone' => '+93700000003',
                'is_active' => true,
            ]
        );
        $receptionist->assignRole('receptionist');
    }
}