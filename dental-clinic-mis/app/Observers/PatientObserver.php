<?php

namespace App\Observers;

use App\Models\Patient;
use App\Models\AuditLog;

class PatientObserver
{
    /**
     * Handle the Patient "created" event.
     */
    public function created(Patient $patient): void
    {
        AuditLog::create([
            'model_type' => Patient::class,
            'model_id' => $patient->id,
            'action' => 'created',
            'old_values' => null,
            'new_values' => $patient->toArray(),
            'user_id' => auth()->id(),
        ]);
    }

    /**
     * Handle the Patient "updated" event.
     */
    public function updated(Patient $patient): void
    {
        AuditLog::create([
            'model_type' => Patient::class,
            'model_id' => $patient->id,
            'action' => 'updated',
            'old_values' => $patient->getOriginal(),
            'new_values' => $patient->toArray(),
            'user_id' => auth()->id(),
        ]);
    }

    /**
     * Handle the Patient "deleted" event.
     */
    public function deleted(Patient $patient): void
    {
        AuditLog::create([
            'model_type' => Patient::class,
            'model_id' => $patient->id,
            'action' => 'deleted',
            'old_values' => $patient->toArray(),
            'new_values' => null,
            'user_id' => auth()->id(),
        ]);
    }

    /**
     * Handle the Patient "restored" event.
     */
    public function restored(Patient $patient): void
    {
        //
    }

    /**
     * Handle the Patient "force deleted" event.
     */
    public function forceDeleted(Patient $patient): void
    {
        //
    }
}