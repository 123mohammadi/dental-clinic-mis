<?php

namespace App\Console\Commands;

use App\Models\Patient;
use App\Services\WhatsAppService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;

class SendIncompleteTreatmentReminders extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reminders:send-incomplete-treatments {--dry-run : Show what would be sent without actually sending}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send WhatsApp reminders to patients with incomplete treatments';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $dryRun = $this->option('dry-run');
        $whatsAppService = new WhatsAppService();

        // Get patients with incomplete treatments and WhatsApp numbers
        $patients = Patient::whereHas('treatments', function($query) {
            $query->where('status', '!=', 'completed');
        })
        ->whereNotNull('whatsapp_number')
        ->where('status', 'active')
        ->get();

        if ($patients->isEmpty()) {
            $this->info('No patients found with incomplete treatments and WhatsApp numbers.');
            return;
        }

        $this->info("Found {$patients->count()} patients with incomplete treatments.");

        $sent = 0;
        $failed = 0;

        foreach ($patients as $patient) {
            $this->line("Processing patient: {$patient->name} ({$patient->whatsapp_number})");

            if ($dryRun) {
                $this->info("DRY RUN: Would send reminder to {$patient->name}");
                $sent++;
                continue;
            }

            try {
                $result = $whatsAppService->sendIncompleteTreatmentReminder($patient);

                if ($result) {
                    $this->info("✓ Reminder sent to {$patient->name}");
                    $sent++;
                } else {
                    $this->error("✗ Failed to send reminder to {$patient->name}");
                    $failed++;
                }
            } catch (\Exception $e) {
                $this->error("✗ Error sending to {$patient->name}: {$e->getMessage()}");
                Log::error("WhatsApp reminder failed for patient {$patient->id}: {$e->getMessage()}");
                $failed++;
            }
        }

        $this->newLine();
        $this->info("Summary:");
        $this->info("Sent: {$sent}");
        $this->info("Failed: {$failed}");

        if ($dryRun) {
            $this->warn("This was a dry run. No messages were actually sent.");
            $this->warn("Remove --dry-run flag to send actual messages.");
        }
    }
}