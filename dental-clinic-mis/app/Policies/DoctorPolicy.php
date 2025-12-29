<?php

namespace App\Policies;

use App\Models\Doctor;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DoctorPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return in_array($user->role, ['admin', 'doctor']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Doctor $doctor): bool
    {
        // Admin can view all doctors
        if ($user->role === 'admin') {
            return true;
        }

        // Doctors can only view their own profile
        return $user->role === 'doctor' && $user->id === $doctor->user_id;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Doctor $doctor): bool
    {
        // Admin can update all doctors
        if ($user->role === 'admin') {
            return true;
        }

        // Doctors can update their own profile if allowed
        return $user->role === 'doctor' &&
               $user->id === $doctor->user_id &&
               $doctor->can_edit_own_profile;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Doctor $doctor): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, Doctor $doctor): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, Doctor $doctor): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can view the doctor's dashboard.
     */
    public function viewDashboard(User $user): bool
    {
        return $user->role === 'doctor';
    }

    /**
     * Determine whether the user can view all patients (for doctors).
     */
    public function viewAllPatients(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can view only their own patients.
     */
    public function viewOwnPatients(User $user, Doctor $doctor): bool
    {
        return $user->role === 'doctor' &&
               $user->id === $doctor->user_id &&
               $doctor->can_view_own_patients_only;
    }
}