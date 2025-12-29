<?php

namespace App\Policies;

use App\Models\HealthMessage;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class HealthMessagePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasRole(['admin', 'receptionist', 'doctor']);
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, HealthMessage $healthMessage): bool
    {
        return $user->hasRole(['admin', 'receptionist', 'doctor']);
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasRole(['admin', 'receptionist', 'doctor']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, HealthMessage $healthMessage): bool
    {
        return $user->hasRole(['admin', 'receptionist', 'doctor']);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, HealthMessage $healthMessage): bool
    {
        return $user->hasRole(['admin', 'receptionist']);
    }

    /**
     * Determine whether the user can restore the model.
     */
    public function restore(User $user, HealthMessage $healthMessage): bool
    {
        return $user->hasRole('admin');
    }

    /**
     * Determine whether the user can permanently delete the model.
     */
    public function forceDelete(User $user, HealthMessage $healthMessage): bool
    {
        return $user->hasRole('admin');
    }
}