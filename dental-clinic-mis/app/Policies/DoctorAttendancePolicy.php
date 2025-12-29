<?php

namespace App\Policies;

use App\Models\DoctorAttendance;
use App\Models\User;
use Illuminate\Auth\Access\Response;

class DoctorAttendancePolicy
{
    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user): bool
    {
        return $user->hasPermissionTo('view attendance');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, DoctorAttendance $attendance): bool
    {
        // Doctors can view their own attendance
        if ($user->hasRole('doctor') && $attendance->doctor_id === $user->doctor->id) {
            return true;
        }

        // Admins and HR can view all attendance
        return $user->hasPermissionTo('view attendance');
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user): bool
    {
        return $user->hasPermissionTo('manage attendance');
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, DoctorAttendance $attendance): bool
    {
        // Cannot update locked attendance
        if ($attendance->isLocked()) {
            return false;
        }

        // Doctors can only update their own attendance for current day
        if ($user->hasRole('doctor')) {
            return $attendance->doctor_id === $user->doctor->id &&
                   $attendance->date->isToday();
        }

        // Admins and HR can update any attendance
        return $user->hasPermissionTo('manage attendance');
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, DoctorAttendance $attendance): bool
    {
        // Cannot delete locked attendance
        if ($attendance->isLocked()) {
            return false;
        }

        return $user->hasPermissionTo('manage attendance');
    }

    /**
     * Determine whether the user can approve attendance.
     */
    public function approve(User $user, DoctorAttendance $attendance): bool
    {
        return $user->hasPermissionTo('approve attendance');
    }

    /**
     * Determine whether the user can lock attendance.
     */
    public function lock(User $user, DoctorAttendance $attendance): bool
    {
        return $user->hasPermissionTo('lock attendance');
    }

    /**
     * Determine whether the user can view reports.
     */
    public function viewReports(User $user): bool
    {
        return $user->hasPermissionTo('view attendance reports');
    }
}