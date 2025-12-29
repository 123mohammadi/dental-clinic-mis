<?php

namespace App\Services;

use App\Models\Notification;
use App\Models\User;
use Illuminate\Support\Facades\Mail;

class NotificationService
{
    public static function sendToUser(User $user, string $type, string $title, string $message, array $data = [])
    {
        if (!$user->shouldReceiveNotification($type)) {
            return;
        }

        // Create in-app notification
        Notification::create([
            'user_id' => $user->id,
            'type' => $type,
            'title' => $title,
            'message' => $message,
            'data' => $data,
        ]);

        // Send email if enabled
        if ($user->getNotificationPreference('email_' . $type)) {
            // Mail::to($user->email)->send(new \App\Mail\NotificationMail($title, $message));
        }

        // SMS would go here if implemented
    }

    public static function sendToRole(string $role, string $type, string $title, string $message, array $data = [])
    {
        $users = User::role($role)->get();

        foreach ($users as $user) {
            self::sendToUser($user, $type, $title, $message, $data);
        }
    }

    public static function sendAppointmentReminder(User $user, $appointment)
    {
        self::sendToUser(
            $user,
            'appointment_reminder',
            'Appointment Reminder',
            "You have an appointment scheduled for {$appointment->appointment_date}",
            ['appointment_id' => $appointment->id]
        );
    }

    public static function sendPaymentDue(User $user, $billing)
    {
        self::sendToUser(
            $user,
            'payment_due',
            'Payment Due',
            "Payment of {$billing->total_amount} is due for invoice {$billing->invoice_number}",
            ['billing_id' => $billing->id]
        );
    }

    public static function sendLowInventoryAlert(User $user, $inventory)
    {
        self::sendToUser(
            $user,
            'low_inventory',
            'Low Inventory Alert',
            "Inventory item {$inventory->name} is running low (current: {$inventory->quantity})",
            ['inventory_id' => $inventory->id]
        );
    }

    public static function sendNewPatientRegistration(User $admin, $patient)
    {
        self::sendToUser(
            $admin,
            'new_patient',
            'New Patient Registration',
            "New patient {$patient->name} has been registered",
            ['patient_id' => $patient->id]
        );
    }

    public static function sendNewTreatmentFollowUp(User $user, $followUp)
    {
        self::sendToUser(
            $user,
            'treatment_follow_up',
            'New Treatment Follow-up',
            "A new follow-up has been scheduled for {$followUp->treatment->patient->name} on {$followUp->scheduled_at->format('Y-m-d')}",
            ['follow_up_id' => $followUp->id, 'treatment_id' => $followUp->treatment_id]
        );
    }

    public static function sendHealthMessage($patient, $healthMessage)
    {
        // Since patients are not users, send email directly
        if ($patient->email) {
            Mail::to($patient->email)->send(new \App\Mail\HealthMessageNotification($healthMessage));
        }
    }
}
