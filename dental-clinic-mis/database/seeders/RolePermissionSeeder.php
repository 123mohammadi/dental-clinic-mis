<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Role;
use Spatie\Permission\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create permissions
        $permissions = [
            // User management
            'view users',
            'create users',
            'edit users',
            'delete users',

            // Patient management
            'view patients',
            'create patients',
            'edit patients',
            'delete patients',

            // Appointment management
            'view appointments',
            'create appointments',
            'edit appointments',
            'delete appointments',

            // Treatment management
            'view treatments',
            'create treatments',
            'edit treatments',
            'delete treatments',

            // Billing management
            'view bills',
            'create bills',
            'edit bills',
            'delete bills',

            // Inventory management
            'view inventory',
            'create inventory',
            'edit inventory',
            'delete inventory',

            // Reports
            'view reports',
            'generate reports',

            // System settings
            'manage settings',

            // Patient Engagement & Follow-Up
            'view patient engagement',
            'manage appointment reminders',
            'manage treatment follow-ups',
            'manage patient reviews',
            'manage health messages',
            'manage loyalty program',
            'manage missed appointments',
            'respond to reviews',
            'send bulk messages',
            'view loyalty program',
        ];

        foreach ($permissions as $permission) {
            Permission::firstOrCreate(['name' => $permission]);
        }

        // Create roles and assign permissions
        $adminRole = Role::firstOrCreate(['name' => 'admin']);
        $adminRole->givePermissionTo(Permission::all());

        $doctorRole = Role::firstOrCreate(['name' => 'doctor']);
        $doctorRole->givePermissionTo([
            'view patients',
            'edit patients',
            'view appointments',
            'create appointments',
            'edit appointments',
            'view treatments',
            'create treatments',
            'edit treatments',
            'view bills',
            'view reports',
            'view patient engagement',
            'manage treatment follow-ups',
            'respond to reviews',
            'view loyalty program',
        ]);

        $receptionistRole = Role::firstOrCreate(['name' => 'receptionist']);
        $receptionistRole->givePermissionTo([
            'view patients',
            'create patients',
            'edit patients',
            'view appointments',
            'create appointments',
            'edit appointments',
            'view bills',
            'create bills',
            'edit bills',
            'view reports',
            'view patient engagement',
            'manage appointment reminders',
            'manage missed appointments',
            'respond to reviews',
            'send bulk messages',
        ]);

        $patientRole = Role::firstOrCreate(['name' => 'patient']);
        $patientRole->givePermissionTo([
            'view patients', // own profile
            'view appointments', // own
            'view bills', // own
        ]);
    }
}
