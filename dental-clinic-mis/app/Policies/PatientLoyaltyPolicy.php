<?php

namespace App\Policies;

use App\Models\PatientLoyalty;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class PatientLoyaltyPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view loyalty program');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, PatientLoyalty $patientLoyalty): bool
    {
        return $user->hasPermissionTo('view loyalty program');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('manage loyalty program');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, PatientLoyalty $patientLoyalty): bool
    {
        return $user->hasPermissionTo('manage loyalty program');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, PatientLoyalty $patientLoyalty): bool
    {
        return $user->hasPermissionTo('manage loyalty program');
    }
}