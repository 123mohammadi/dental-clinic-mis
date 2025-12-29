<?php

namespace App\Services;

use App\Models\Doctor;
use App\Models\Appointment;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class WhatsAppService
{
    /**
     * Send WhatsApp message to doctor when appointment starts
     */
    public function sendAppointmentStartNotification(Doctor $doctor, Appointment $appointment)
    {
        if (!$doctor->whatsapp_number) {
            Log::info("No WhatsApp number for doctor {$doctor->user->name}");
            return false;
        }

        $message = $this->buildAppointmentStartMessage($doctor, $appointment);

        return $this->sendMessage($doctor->whatsapp_number, $message);
    }

    /**
     * Send WhatsApp message to doctor for appointment reminder
     */
    public function sendAppointmentReminder(Doctor $doctor, Appointment $appointment)
    {
        if (!$doctor->whatsapp_number) {
            Log::info("No WhatsApp number for doctor {$doctor->user->name}");
            return false;
        }

        $message = $this->buildAppointmentReminderMessage($doctor, $appointment);

        return $this->sendMessage($doctor->whatsapp_number, $message);
    }

    /**
     * Send WhatsApp message to doctor for follow-up reminder
     */
    public function sendFollowUpReminder(Doctor $doctor, $followUp)
    {
        if (!$doctor->whatsapp_number) {
            Log::info("No WhatsApp number for doctor {$doctor->user->name}");
            return false;
        }

        $message = $this->buildFollowUpReminderMessage($doctor, $followUp);

        return $this->sendMessage($doctor->whatsapp_number, $message);
    }

    /**
     * Send message via WhatsApp API
     * Note: This is a basic implementation. In production, you would use
     * a proper WhatsApp Business API or third-party service like Twilio
     */
    private function sendMessage(string $phoneNumber, string $message): bool
    {
        try {
            // Clean phone number
            $cleanNumber = preg_replace('/[^\d]/', '', $phoneNumber);

            // Add country code if not present
            if (!str_starts_with($cleanNumber, '93') && !str_starts_with($cleanNumber, '+93')) {
                $cleanNumber = '93' . $cleanNumber;
            }

            // For now, we'll just log the message
            // In production, integrate with WhatsApp Business API
            Log::info("WhatsApp message to {$cleanNumber}: {$message}");

            // You can integrate with services like:
            // - 360Dialog WhatsApp API
            // - Twilio WhatsApp
            // - MessageBird
            // - Or Afghan local WhatsApp services

            // Example integration (uncomment and configure):
            /*
            $response = Http::post('https://api.whatsapp.com/send', [
                'to' => $cleanNumber,
                'message' => $message,
                'api_key' => config('services.whatsapp.api_key'),
            ]);

            return $response->successful();
            */

            return true; // Return true for logging purposes

        } catch (\Exception $e) {
            Log::error("WhatsApp message failed: " . $e->getMessage());
            return false;
        }
    }

    private function buildAppointmentStartMessage(Doctor $doctor, Appointment $appointment): string
    {
        $patientName = $appointment->patient->name;
        $appointmentTime = $appointment->appointment_time;
        $appointmentDate = $appointment->appointment_date->format('M j, Y');

        return "🔔 Appointment Started!\n\n" .
               "Patient: {$patientName}\n" .
               "Time: {$appointmentTime}\n" .
               "Date: {$appointmentDate}\n" .
               "Type: {$appointment->type}\n\n" .
               "Please attend to your patient.";
    }

    private function buildAppointmentReminderMessage(Doctor $doctor, Appointment $appointment): string
    {
        $patientName = $appointment->patient->name;
        $appointmentTime = $appointment->appointment_time;
        $appointmentDate = $appointment->appointment_date->format('M j, Y');

        return "⏰ Appointment Reminder\n\n" .
               "Patient: {$patientName}\n" .
               "Time: {$appointmentTime}\n" .
               "Date: {$appointmentDate}\n" .
               "Type: {$appointment->type}\n\n" .
               "Appointment starts in 15 minutes.";
    }

    private function buildFollowUpReminderMessage(Doctor $doctor, $followUp): string
    {
        $patientName = $followUp->treatment->patient->name;
        $treatmentName = $followUp->treatment->treatmentType->name ?? 'Treatment';
        $followUpDate = $followUp->follow_up_date->format('M j, Y');

        return "📋 Follow-up Reminder\n\n" .
               "Patient: {$patientName}\n" .
               "Treatment: {$treatmentName}\n" .
               "Due Date: {$followUpDate}\n\n" .
               "Please schedule follow-up appointment.";
    }

    /**
     * Send WhatsApp reminder to patients with incomplete treatments
     */
    public function sendIncompleteTreatmentReminder($patient)
    {
        if (!$patient->whatsapp_number) {
            Log::info("No WhatsApp number for patient {$patient->name}");
            return false;
        }

        $message = $this->buildIncompleteTreatmentMessage($patient);

        return $this->sendMessage($patient->whatsapp_number, $message);
    }

    private function buildIncompleteTreatmentMessage($patient): string
    {
        $incompleteTreatments = $patient->getIncompleteTreatments();
        $treatmentList = $incompleteTreatments->map(function($treatment) {
            return "- " . ($treatment->treatmentType->name ?? 'Treatment') . " (" . ucfirst(str_replace('_', ' ', $treatment->status)) . ")";
        })->join("\n");

        return "🦷 Dental Clinic Reminder\n\n" .
               "Dear {$patient->name},\n\n" .
               "We noticed you have incomplete treatments:\n\n" .
               "{$treatmentList}\n\n" .
               "Please visit our clinic to complete your treatment.\n" .
               "Contact us to schedule an appointment.\n\n" .
               "Thank you for choosing our services!";
    }
}