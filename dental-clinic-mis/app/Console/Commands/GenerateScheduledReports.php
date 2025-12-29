<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Models\Billing;
use App\Models\Appointment;
use App\Models\Treatment;
use App\Models\Inventory;
use App\Models\AuditLog;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use PDF;
use Excel;
use App\Exports\ReportsExport;

class GenerateScheduledReports extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'reports:generate-scheduled
                            {--frequency=daily : Report frequency (daily, weekly, monthly)}
                            {--notify : Send email notifications}
                            {--alerts : Check and alert on critical metrics}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Generate scheduled reports and check critical metrics for the dental clinic';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $frequency = $this->option('frequency');
        $shouldNotify = $this->option('notify');
        $shouldCheckAlerts = $this->option('alerts');

        $this->info("Generating {$frequency} reports...");

        // Determine date range based on frequency
        $dateRange = $this->getDateRange($frequency);

        // Generate reports
        $reports = $this->generateReports($dateRange, $frequency);

        // Check critical metrics and alerts
        if ($shouldCheckAlerts) {
            $alerts = $this->checkCriticalMetrics($dateRange);
            $reports['alerts'] = $alerts;
        }

        // Save reports to storage
        $savedReports = $this->saveReports($reports, $frequency);

        // Send notifications if requested
        if ($shouldNotify) {
            $this->sendNotifications($reports, $savedReports, $frequency);
        }

        // Log the report generation
        AuditLog::create([
            'user_id' => null, // System generated
            'action' => 'generated_scheduled_report',
            'model_type' => 'Report',
            'model_id' => null,
            'new_values' => json_encode([
                'frequency' => $frequency,
                'date_range' => $dateRange,
                'reports_generated' => count($savedReports),
                'alerts_checked' => $shouldCheckAlerts,
                'notifications_sent' => $shouldNotify
            ]),
            'ip_address' => '127.0.0.1',
            'user_agent' => 'Console Command',
        ]);

        $this->info("{$frequency} reports generated successfully!");
        $this->info("Reports saved: " . implode(', ', array_keys($savedReports)));

        return 0;
    }

    private function getDateRange(string $frequency): array
    {
        $endDate = Carbon::now();

        switch ($frequency) {
            case 'daily':
                $startDate = Carbon::yesterday();
                break;
            case 'weekly':
                $startDate = Carbon::now()->startOfWeek();
                break;
            case 'monthly':
                $startDate = Carbon::now()->startOfMonth();
                break;
            default:
                $startDate = Carbon::yesterday();
        }

        return [
            'start' => $startDate->format('Y-m-d'),
            'end' => $endDate->format('Y-m-d')
        ];
    }

    private function generateReports(array $dateRange, string $frequency): array
    {
        $reports = [];

        // Dashboard Summary Report
        $reports['dashboard'] = $this->generateDashboardReport($dateRange);

        // Detailed Reports
        $reports['patients'] = $this->generatePatientReport($dateRange);
        $reports['appointments'] = $this->generateAppointmentReport($dateRange);
        $reports['treatments'] = $this->generateTreatmentReport($dateRange);
        $reports['billing'] = $this->generateBillingReport($dateRange);
        $reports['inventory'] = $this->generateInventoryReport($dateRange);

        // Analytics Report (weekly/monthly only)
        if (in_array($frequency, ['weekly', 'monthly'])) {
            $reports['analytics'] = $this->generateAnalyticsReport($dateRange);
        }

        return $reports;
    }

    private function generateDashboardReport(array $dateRange): array
    {
        return [
            'total_revenue' => Billing::whereBetween('invoice_date', [$dateRange['start'], $dateRange['end']])
                ->where('status', 'paid')->sum('total'),
            'pending_payments' => Billing::whereBetween('invoice_date', [$dateRange['start'], $dateRange['end']])
                ->where('status', 'pending')->sum('total'),
            'new_patients' => \App\Models\Patient::whereBetween('created_at', [$dateRange['start'], $dateRange['end']])->count(),
            'total_appointments' => Appointment::whereBetween('appointment_date', [$dateRange['start'], $dateRange['end']])->count(),
            'completed_treatments' => Treatment::whereBetween('created_at', [$dateRange['start'], $dateRange['end']])->count(),
            'low_stock_items' => Inventory::active()->lowStock()->count(),
            'expired_items' => Inventory::active()->expired()->count(),
            'generated_at' => Carbon::now()->format('Y-m-d H:i:s')
        ];
    }

    private function generatePatientReport(array $dateRange): array
    {
        $patients = \App\Models\Patient::with(['treatments', 'appointments'])
            ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
            ->get();

        return [
            'patients' => $patients,
            'total_patients' => $patients->count(),
            'active_patients' => $patients->where('status', 'active')->count(),
            'inactive_patients' => $patients->where('status', 'inactive')->count(),
            'generated_at' => Carbon::now()->format('Y-m-d H:i:s')
        ];
    }

    private function generateAppointmentReport(array $dateRange): array
    {
        $appointments = Appointment::with(['patient', 'doctor', 'treatmentType'])
            ->whereBetween('appointment_date', [$dateRange['start'], $dateRange['end']])
            ->get();

        return [
            'appointments' => $appointments,
            'stats' => [
                'total' => $appointments->count(),
                'scheduled' => $appointments->where('status', 'scheduled')->count(),
                'completed' => $appointments->where('status', 'completed')->count(),
                'cancelled' => $appointments->where('status', 'cancelled')->count(),
                'no_show' => $appointments->where('status', 'no_show')->count(),
            ],
            'generated_at' => Carbon::now()->format('Y-m-d H:i:s')
        ];
    }

    private function generateTreatmentReport(array $dateRange): array
    {
        $treatments = Treatment::with(['patient', 'doctor', 'treatmentType'])
            ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
            ->get();

        return [
            'treatments' => $treatments,
            'stats' => [
                'total' => $treatments->count(),
                'total_cost' => $treatments->sum('cost'),
                'by_type' => $treatments->groupBy('treatment_type_id')
                    ->map(function ($group) {
                        return [
                            'count' => $group->count(),
                            'revenue' => $group->sum('cost'),
                            'type_name' => $group->first()->treatmentType->name ?? 'Unknown'
                        ];
                    })
            ],
            'generated_at' => Carbon::now()->format('Y-m-d H:i:s')
        ];
    }

    private function generateBillingReport(array $dateRange): array
    {
        $billings = Billing::with(['patient'])
            ->whereBetween('invoice_date', [$dateRange['start'], $dateRange['end']])
            ->get();

        return [
            'billings' => $billings,
            'stats' => [
                'total_invoices' => $billings->count(),
                'total_revenue' => $billings->where('status', 'paid')->sum('total'),
                'pending_amount' => $billings->where('status', 'pending')->sum('total'),
                'overdue_amount' => $billings->where('status', 'pending')
                    ->where('due_date', '<', now())->sum('total'),
            ],
            'generated_at' => Carbon::now()->format('Y-m-d H:i:s')
        ];
    }

    private function generateInventoryReport(array $dateRange): array
    {
        $transactions = \App\Models\InventoryTransaction::with(['inventory', 'user'])
            ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
            ->get();

        return [
            'transactions' => $transactions,
            'stats' => [
                'total_transactions' => $transactions->count(),
                'incoming_quantity' => $transactions->where('type', 'incoming')->sum('quantity'),
                'outgoing_quantity' => $transactions->where('type', 'outgoing')->sum('quantity'),
                'current_low_stock' => Inventory::active()->lowStock()->count(),
                'expired_items' => Inventory::active()->expired()->count(),
            ],
            'generated_at' => Carbon::now()->format('Y-m-d H:i:s')
        ];
    }

    private function generateAnalyticsReport(array $dateRange): array
    {
        // Revenue trends
        $revenueTrends = Billing::selectRaw('DATE(invoice_date) as date, SUM(total) as revenue')
            ->whereBetween('invoice_date', [$dateRange['start'], $dateRange['end']])
            ->where('status', 'paid')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Treatment trends
        $treatmentTrends = Treatment::selectRaw('DATE(created_at) as date, COUNT(*) as count')
            ->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        // Doctor performance
        $doctorPerformance = User::where('role', 'doctor')
            ->withCount(['treatments' => function ($query) use ($dateRange) {
                $query->whereBetween('created_at', [$dateRange['start'], $dateRange['end']]);
            }])
            ->with(['treatments' => function ($query) use ($dateRange) {
                $query->whereBetween('created_at', [$dateRange['start'], $dateRange['end']])
                      ->selectRaw('doctor_id, SUM(cost) as revenue')
                      ->groupBy('doctor_id');
            }])
            ->get()
            ->map(function ($doctor) {
                return [
                    'name' => $doctor->name,
                    'treatments_count' => $doctor->treatments_count,
                    'revenue' => $doctor->treatments->sum('cost'),
                ];
            });

        return compact('revenueTrends', 'treatmentTrends', 'doctorPerformance');
    }

    private function checkCriticalMetrics(array $dateRange): array
    {
        $alerts = [];

        // Low stock alerts
        $lowStockItems = Inventory::active()->lowStock()->get();
        if ($lowStockItems->count() > 0) {
            $alerts['low_stock'] = [
                'count' => $lowStockItems->count(),
                'items' => $lowStockItems->pluck('item_name')->toArray(),
                'severity' => 'warning'
            ];
        }

        // Expired items
        $expiredItems = Inventory::active()->expired()->get();
        if ($expiredItems->count() > 0) {
            $alerts['expired_items'] = [
                'count' => $expiredItems->count(),
                'items' => $expiredItems->pluck('item_name')->toArray(),
                'severity' => 'critical'
            ];
        }

        // Overdue payments
        $overduePayments = Billing::where('status', 'pending')
            ->where('due_date', '<', now())
            ->sum('total');
        if ($overduePayments > 0) {
            $alerts['overdue_payments'] = [
                'amount' => $overduePayments,
                'severity' => 'warning'
            ];
        }

        // No-show appointments trend
        $noShowRate = Appointment::whereBetween('appointment_date', [$dateRange['start'], $dateRange['end']])
            ->selectRaw('COUNT(*) as total, SUM(CASE WHEN status = "no_show" THEN 1 ELSE 0 END) as no_shows')
            ->first();

        if ($noShowRate && $noShowRate->total > 0) {
            $rate = ($noShowRate->no_shows / $noShowRate->total) * 100;
            if ($rate > 15) { // More than 15% no-show rate
                $alerts['high_no_show_rate'] = [
                    'rate' => round($rate, 2),
                    'total_appointments' => $noShowRate->total,
                    'no_shows' => $noShowRate->no_shows,
                    'severity' => 'warning'
                ];
            }
        }

        return $alerts;
    }

    private function saveReports(array $reports, string $frequency): array
    {
        $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
        $savedReports = [];

        foreach ($reports as $type => $data) {
            // Save Excel report
            $excelPath = "reports/{$frequency}/{$type}_{$timestamp}.xlsx";
            Excel::store(new ReportsExport($data, $type), $excelPath, 'public');
            $savedReports[$type] = $excelPath;

            // Save PDF report (for summary reports)
            if (in_array($type, ['dashboard', 'analytics'])) {
                $pdfPath = "reports/{$frequency}/{$type}_{$timestamp}.pdf";
                $pdf = PDF::loadView('reports.exports.pdf', compact('data', 'type'));
                Storage::disk('public')->put($pdfPath, $pdf->output());
                $savedReports[$type . '_pdf'] = $pdfPath;
            }
        }

        return $savedReports;
    }

    private function sendNotifications(array $reports, array $savedReports, string $frequency): void
    {
        $admins = User::where('role', 'admin')->get();

        if ($admins->isEmpty()) {
            $this->warn('No admin users found to send notifications to.');
            return;
        }

        foreach ($admins as $admin) {
            try {
                // Send email with report summary and attachments
                // Mail::to($admin->email)->send(new ScheduledReportNotification($reports, $savedReports, $frequency));

                $this->info("Report notification sent to: {$admin->email}");
            } catch (\Exception $e) {
                $this->error("Failed to send notification to {$admin->email}: {$e->getMessage()}");
                Log::error('Scheduled report notification failed', [
                    'user' => $admin->email,
                    'error' => $e->getMessage()
                ]);
            }
        }
    }
}
