<?php

namespace App\Console\Commands;

use App\Models\Billing;
use App\Models\AuditLog;
use Illuminate\Console\Command;

class CheckOverduePayments extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'billing:check-overdue {--notify : Send notifications for overdue payments}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for overdue payments and update billing status';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking for overdue payments...');

        // Find billings that are past due date and not fully paid
        $overdueBillings = Billing::where('due_date', '<', now())
            ->where('status', '!=', 'paid')
            ->whereNotNull('due_date')
            ->get();

        $updatedCount = 0;

        foreach ($overdueBillings as $billing) {
            $oldStatus = $billing->status;

            // Update status to overdue
            $billing->update(['status' => 'overdue']);

            // Log the status change
            AuditLog::create([
                'user_id' => null, // System action
                'action' => 'auto_status_update',
                'model_type' => 'Billing',
                'model_id' => $billing->id,
                'old_values' => json_encode(['status' => $oldStatus]),
                'new_values' => json_encode(['status' => 'overdue']),
                'ip_address' => '127.0.0.1',
                'user_agent' => 'System Cron Job',
            ]);

            $updatedCount++;

            $this->line("Updated billing #{$billing->invoice_number} to overdue status");
        }

        $this->info("Updated {$updatedCount} billings to overdue status");

        // Optional: Send notifications
        if ($this->option('notify') && $updatedCount > 0) {
            $this->info('Sending overdue payment notifications...');
            // Here you could implement email/SMS notifications
            // For now, just log that notifications would be sent
            $this->info("Would send notifications for {$updatedCount} overdue billings");
        }

        return Command::SUCCESS;
    }
}
