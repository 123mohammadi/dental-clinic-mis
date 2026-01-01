<?php

namespace App\Policies;

use App\Models\AuditLog;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class AuditLogPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any audit logs.
     */
    public function viewAny(User $user)
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can view the audit log.
     */
    public function view(User $user, AuditLog $auditLog)
    {
        return $user->role === 'admin';
    }

    /**
     * Determine whether the user can create audit logs.
     */
    public function create(User $user)
    {
        // Audit logs are created automatically by the system
        return false;
    }

    /**
     * Determine whether the user can update the audit log.
     */
    public function update(User $user, AuditLog $auditLog)
    {
        // Audit logs are immutable
        return false;
    }

    /**
     * Determine whether the user can delete the audit log.
     */
    public function delete(User $user, AuditLog $auditLog)
    {
        // Audit logs should not be deleted for compliance
        return false;
    }

    /**
     * Determine whether the user can restore the audit log.
     */
    public function restore(User $user, AuditLog $auditLog)
    {
        return false;
    }

    /**
     * Determine whether the user can permanently delete the audit log.
     */
    public function forceDelete(User $user, AuditLog $auditLog)
    {
        return false;
    }
}