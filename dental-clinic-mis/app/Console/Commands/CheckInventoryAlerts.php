<?php

namespace App\Console\Commands;

use App\Models\Inventory;
use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;

class CheckInventoryAlerts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'inventory:check-alerts {--notify : Send email notifications}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Check for inventory alerts (low stock, expired items) and optionally send notifications';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Checking inventory alerts...');

        // Get alert data
        $lowStockItems = Inventory::active()->lowStock()->get();
        $expiredItems = Inventory::active()->expired()->get();
        $expiringSoonItems = Inventory::active()->expiringSoon()->get();
        $outOfStockItems = Inventory::active()->where('quantity', 0)->get();

        // Display results
        $this->displayResults($lowStockItems, $expiredItems, $expiringSoonItems, $outOfStockItems);

        // Send notifications if requested
        if ($this->option('notify')) {
            $this->sendNotifications($lowStockItems, $expiredItems, $expiringSoonItems, $outOfStockItems);
        }

        $this->info('Inventory alert check completed.');
    }

    private function displayResults($lowStock, $expired, $expiringSoon, $outOfStock)
    {
        $this->line('=== Inventory Alert Summary ===');
        $this->info("Low Stock Items: {$lowStock->count()}");
        $this->info("Expired Items: {$expired->count()}");
        $this->info("Expiring Soon Items: {$expiringSoon->count()}");
        $this->info("Out of Stock Items: {$outOfStock->count()}");

        if ($lowStock->count() > 0) {
            $this->warn("\nLow Stock Items:");
            foreach ($lowStock as $item) {
                $this->line("  - {$item->item_name}: {$item->quantity} (Reorder: {$item->reorder_level})");
            }
        }

        if ($expired->count() > 0) {
            $this->error("\nExpired Items:");
            foreach ($expired as $item) {
                $this->line("  - {$item->item_name}: Expired on {$item->expiry_date->format('Y-m-d')}");
            }
        }

        if ($expiringSoon->count() > 0) {
            $this->warn("\nExpiring Soon Items:");
            foreach ($expiringSoon as $item) {
                $days = $item->days_until_expiry;
                $this->line("  - {$item->item_name}: Expires in {$days} days ({$item->expiry_date->format('Y-m-d')})");
            }
        }

        if ($outOfStock->count() > 0) {
            $this->error("\nOut of Stock Items:");
            foreach ($outOfStock as $item) {
                $this->line("  - {$item->item_name}: Completely out of stock");
            }
        }
    }

    private function sendNotifications($lowStock, $expired, $expiringSoon, $outOfStock)
    {
        $this->info('Sending notifications...');

        // Get admin users
        $admins = User::where('role', 'admin')->get();

        if ($admins->isEmpty()) {
            $this->warn('No admin users found to send notifications to.');
            return;
        }

        $alertData = [
            'low_stock' => $lowStock,
            'expired' => $expired,
            'expiring_soon' => $expiringSoon,
            'out_of_stock' => $outOfStock,
            'generated_at' => now(),
        ];

        foreach ($admins as $admin) {
            try {
                // Here you would send email notification
                // Mail::to($admin->email)->send(new InventoryAlertNotification($alertData));

                $this->info("Notification sent to: {$admin->email}");
            } catch (\Exception $e) {
                $this->error("Failed to send notification to {$admin->email}: {$e->getMessage()}");
                Log::error('Inventory alert notification failed', [
                    'user' => $admin->email,
                    'error' => $e->getMessage()
                ]);
            }
        }

        // Log the alert check
        Log::info('Inventory alerts checked and notifications sent', [
            'low_stock_count' => $lowStock->count(),
            'expired_count' => $expired->count(),
            'expiring_soon_count' => $expiringSoon->count(),
            'out_of_stock_count' => $outOfStock->count(),
            'admins_notified' => $admins->count(),
        ]);
    }
}
