<?php

namespace App\Policies;

use App\Models\SalaryCalculation;
use App\Models\User;

class SalaryCalculationPolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, SalaryCalculation $calculation): bool
    {
        return $user->role === 'admin';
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
    public function update(User $user, SalaryCalculation $calculation): bool
    {
        return $user->role === 'admin' && !$calculation->locked;
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, SalaryCalculation $calculation): bool
    {
        return $user->role === 'admin' && !$calculation->locked;
    }

    /**
     * Determine whether the user can approve the calculation.
     */
    public function approve(User $user, SalaryCalculation $calculation): bool
    {
        return $user->role === 'admin' && !$calculation->locked;
    }
}