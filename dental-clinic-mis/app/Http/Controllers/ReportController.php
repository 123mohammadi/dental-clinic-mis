<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Billing;
use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Treatment;
use App\Models\Inventory;
use App\Models\InventoryTransaction;
use App\Models\InventoryUsage;
use App\Models\User;
use App\Models\AuditLog;
use Carbon\Carbon;
use PDF;
use Excel;
use App\Exports\ReportsExport;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function index(Request $request)
    {
        // Role-based access control
        $user = Auth::user();
        $allowedReports = $this->getAllowedReports($user);

        $reportType = $request->get('type', 'dashboard');
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Cache dashboard data for 5 minutes
        $cacheKey = "reports.{$reportType}.{$startDate}.{$endDate}." . ($user->role === 'doctor' ? $user->id : 'admin');

        $data = Cache::remember($cacheKey, 300, function () use ($reportType, $startDate, $endDate, $user, $request) {
            return $this->getReportData($reportType, $startDate, $endDate, $user, $request);
        });

        // Log report access
        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'viewed_report',
            'model_type' => 'Report',
            'model_id' => null,
            'new_values' => json_encode(['type' => $reportType, 'start_date' => $startDate, 'end_date' => $endDate]),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        // Add common variables needed by the view
        $data['allowedReports'] = $allowedReports;
        $data['currentReport'] = $reportType;
        $data['startDate'] = $startDate;
        $data['endDate'] = $endDate;
        $data['doctorId'] = $request->get('doctor_id'); // Add missing doctorId
        $data['doctors'] = User::where('role', 'doctor')->get();
        $data['treatmentTypes'] = \App\Models\TreatmentType::all();

        // For dashboard view, ensure all required variables are present for backward compatibility
        if ($reportType === 'dashboard') {
            // The data array already contains the dashboard metrics from getReportData
            // Extract them for the view with fallback defaults
            $data['totalRevenue'] = $data['totalRevenue'] ?? 0;
            $data['pendingPayments'] = $data['pendingPayments'] ?? 0;
            $data['newPatients'] = $data['newPatients'] ?? 0;
            $data['totalAppointments'] = $data['totalAppointments'] ?? 0;
            $data['totalTreatments'] = $data['completedTreatments'] ?? 0;
            $data['revenueByMonth'] = $data['revenueByMonth'] ?? [];
            $data['appointmentsByStatus'] = $data['appointmentsByStatus'] ?? [];
            $data['treatmentsByType'] = $data['treatmentsByType'] ?? []; // Keep the chart data
            $data['patientDemographics'] = $data['patientDemographics'] ?? [];

            // Override the treatmentTypes for the dropdown with the model collection
            $data['treatmentTypesModel'] = $data['treatmentTypes']; // Rename to avoid conflict
            $data['treatmentTypes'] = \App\Models\TreatmentType::all(); // For the dropdown
        }

        return view('reports.index', $data);
    }

    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        $data = $this->getDashboardData($startDate, $endDate, $user);

        return response()->json($data);
    }

    public function export(Request $request)
    {
        $user = Auth::user();
        $reportType = $request->get('type', 'dashboard');
        $format = $request->get('format', 'pdf');
        $startDate = $request->get('start_date', Carbon::now()->startOfMonth()->format('Y-m-d'));
        $endDate = $request->get('end_date', Carbon::now()->endOfMonth()->format('Y-m-d'));

        // Check permissions
        if (!$this->canAccessReport($user, $reportType)) {
            abort(403, 'Access denied to this report type.');
        }

        $data = $this->getReportData($reportType, $startDate, $endDate, $user, $request);
        $filename = "report_{$reportType}_" . Carbon::now()->format('Y-m-d_H-i-s');

        // Log export action
        AuditLog::create([
            'user_id' => $user->id,
            'action' => 'exported_report',
            'model_type' => 'Report',
            'model_id' => null,
            'new_values' => json_encode([
                'type' => $reportType,
                'format' => $format,
                'start_date' => $startDate,
                'end_date' => $endDate
            ]),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        switch ($format) {
            case 'pdf':
                $pdf = PDF::loadView('reports.exports.pdf', $data);
                return $pdf->download($filename . '.pdf');

            case 'excel':
                return Excel::download(new ReportsExport($data, $reportType), $filename . '.xlsx');

            case 'csv':
                return $this->exportCsv($data, $reportType, $filename);

            default:
                abort(400, 'Invalid export format.');
        }
    }

    private function getReportData(string $type, string $startDate, string $endDate, $user, Request $request): array
    {
        $baseQuery = $this->applyFilters($user, $request);

        switch ($type) {
            case 'patients':
                return $this->getPatientReport($startDate, $endDate, $baseQuery, $request);

            case 'appointments':
                return $this->getAppointmentReport($startDate, $endDate, $baseQuery, $request);

            case 'treatments':
                return $this->getTreatmentReport($startDate, $endDate, $baseQuery, $request);

            case 'billing':
                return $this->getBillingReport($startDate, $endDate, $baseQuery, $request);

            case 'inventory':
                return $this->getInventoryReport($startDate, $endDate, $baseQuery, $request);

            case 'analytics':
                return $this->getAnalyticsReport($startDate, $endDate, $baseQuery, $request);

            case 'dashboard':
            default:
                return $this->getDashboardReport($startDate, $endDate, $baseQuery, $request);
        }
    }

    private function getDashboardReport(string $startDate, string $endDate, $baseQuery, Request $request): array
    {
        // Key metrics
        $totalRevenue = Billing::whereBetween('invoice_date', [$startDate, $endDate])
            ->where('status', 'paid')
            ->sum('total');

        $pendingPayments = Billing::whereBetween('invoice_date', [$startDate, $endDate])
            ->where('status', 'pending')
            ->sum('total');

        $newPatients = Patient::whereBetween('created_at', [$startDate, $endDate])->count();
        $totalAppointments = Appointment::whereBetween('appointment_date', [$startDate, $endDate])->count();
        try {
            $completedTreatments = Treatment::whereBetween('created_at', [$startDate, $endDate])->count();
        } catch (\Exception $e) {
            $completedTreatments = 0;
        }

        // Charts data
        $revenueByMonth = $this->getRevenueByMonth($startDate, $endDate);
        $appointmentsByStatus = $this->getAppointmentsByStatus($startDate, $endDate);
        $treatmentsByType = $this->getTreatmentsByType($startDate, $endDate);
        $patientDemographics = $this->getPatientDemographics();

        // Recent activities
        $recentAppointments = Appointment::with(['patient', 'doctor'])
            ->latest('appointment_date')
            ->limit(5)
            ->get();

        $recentPayments = Billing::with(['patient'])
            ->where('status', 'paid')
            ->latest('updated_at')
            ->limit(5)
            ->get();

        return compact(
            'totalRevenue',
            'pendingPayments',
            'newPatients',
            'totalAppointments',
            'completedTreatments',
            'revenueByMonth',
            'appointmentsByStatus',
            'treatmentsByType',
            'patientDemographics',
            'recentAppointments',
            'recentPayments'
        );
    }

    private function getPatientReport(string $startDate, string $endDate, $baseQuery, Request $request): array
    {
        $query = Patient::query();

        try {
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
        } catch (\Exception $e) {
            // Status column doesn't exist
        }

        $patients = $query->whereBetween('created_at', [$startDate, $endDate])
            ->with(['treatments', 'appointments'])
            ->paginate(50);

        $totalPatients = $patients->total();

        try {
            $activePatients = Patient::where('status', 'active')->count();
            $inactivePatients = Patient::where('status', 'inactive')->count();
        } catch (\Exception $e) {
            $activePatients = 0;
            $inactivePatients = 0;
        }

        return compact('patients', 'totalPatients', 'activePatients', 'inactivePatients');
    }

    private function getAppointmentReport(string $startDate, string $endDate, $baseQuery, Request $request): array
    {
        $query = Appointment::with(['patient', 'doctor', 'treatmentType']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('doctor_id')) {
            $query->where('doctor_id', $request->doctor_id);
        }

        $appointments = $query->whereBetween('appointment_date', [$startDate, $endDate])
            ->orderBy('appointment_date', 'desc')
            ->paginate(50);

        $stats = [
            'total' => $appointments->total(),
            'scheduled' => Appointment::whereBetween('appointment_date', [$startDate, $endDate])->where('status', 'scheduled')->count(),
            'completed' => Appointment::whereBetween('appointment_date', [$startDate, $endDate])->where('status', 'completed')->count(),
            'cancelled' => Appointment::whereBetween('appointment_date', [$startDate, $endDate])->where('status', 'cancelled')->count(),
            'no_show' => Appointment::whereBetween('appointment_date', [$startDate, $endDate])->where('status', 'no_show')->count(),
        ];

        return compact('appointments', 'stats');
    }

    private function getTreatmentReport(string $startDate, string $endDate, $baseQuery, Request $request): array
    {
        try {
            $query = Treatment::with(['patient', 'doctor', 'treatmentType', 'appointment']);

            if ($request->filled('doctor_id')) {
                $query->where('doctor_id', $request->doctor_id);
            }

            if ($request->filled('treatment_type_id')) {
                $query->where('treatment_type_id', $request->treatment_type_id);
            }

            $treatments = $query->whereBetween('created_at', [$startDate, $endDate])
                ->orderBy('created_at', 'desc')
                ->paginate(50);

            // Doctor performance for treatments
            $doctorPerformance = User::where('role', 'doctor')
                ->withCount(['treatments' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('created_at', [$startDate, $endDate]);
                }])
                ->with(['treatments' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('created_at', [$startDate, $endDate])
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

            $stats = [
                'total' => $treatments->total(),
                'total_cost' => Treatment::whereBetween('created_at', [$startDate, $endDate])->sum('cost'),
                'by_type' => Treatment::selectRaw('treatment_type_id, COUNT(*) as count, SUM(cost) as revenue')
                    ->with('treatmentType')
                    ->whereBetween('created_at', [$startDate, $endDate])
                    ->groupBy('treatment_type_id')
                    ->get(),
            ];

            return compact('treatments', 'stats', 'doctorPerformance');
        } catch (\Exception $e) {
            return [
                'treatments' => new \Illuminate\Pagination\LengthAwarePaginator([], 0, 50),
                'stats' => ['total' => 0, 'total_cost' => 0, 'by_type' => collect()],
                'doctorPerformance' => collect()
            ];
        }
    }

    private function getBillingReport(string $startDate, string $endDate, $baseQuery, Request $request): array
    {
        $query = Billing::with(['patient', 'treatment']);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $billings = $query->whereBetween('invoice_date', [$startDate, $endDate])
            ->orderBy('invoice_date', 'desc')
            ->paginate(50);

        $stats = [
            'total_invoices' => $billings->total(),
            'total_revenue' => Billing::whereBetween('invoice_date', [$startDate, $endDate])->where('status', 'paid')->sum('total'),
            'pending_amount' => Billing::whereBetween('invoice_date', [$startDate, $endDate])->where('status', 'pending')->sum('total'),
            'overdue_amount' => Billing::whereBetween('invoice_date', [$startDate, $endDate])
                ->where('status', 'pending')
                ->where('due_date', '<', now())
                ->sum('total'),
            'by_status' => Billing::selectRaw('status, COUNT(*) as count, SUM(total) as amount')
                ->whereBetween('invoice_date', [$startDate, $endDate])
                ->groupBy('status')
                ->get(),
        ];

        return compact('billings', 'stats');
    }

    private function getInventoryReport(string $startDate, string $endDate, $baseQuery, Request $request): array
    {
        $query = InventoryTransaction::with(['inventory', 'user']);

        if ($request->filled('type')) {
            $query->where('type', $request->type);
        }

        $transactions = $query->whereBetween('created_at', [$startDate, $endDate])
            ->orderBy('created_at', 'desc')
            ->paginate(50);

        $stats = [
            'total_transactions' => $transactions->total(),
            'incoming_quantity' => InventoryTransaction::whereBetween('created_at', [$startDate, $endDate])
                ->where('type', 'incoming')->sum('quantity'),
            'outgoing_quantity' => InventoryTransaction::whereBetween('created_at', [$startDate, $endDate])
                ->where('type', 'outgoing')->sum('quantity'),
            'low_stock_items' => Inventory::active()->lowStock()->count(),
            'expired_items' => Inventory::active()->expired()->count(),
            'total_inventory_value' => Inventory::active()->sum(\DB::raw('quantity * unit_price')),
            'inventory_count' => Inventory::active()->count(),
        ];

        return compact('transactions', 'stats');
    }

    private function getAnalyticsReport(string $startDate, string $endDate, $baseQuery, Request $request): array
    {
        try {
            // Treatment trends
            $treatmentTrends = Treatment::selectRaw('DATE(created_at) as date, COUNT(*) as count')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy('date')
                ->orderBy('date')
                ->get();
        } catch (\Exception $e) {
            $treatmentTrends = collect();
        }

        // Revenue trends
        $revenueTrends = Billing::selectRaw('DATE(invoice_date) as date, SUM(total) as revenue')
            ->whereBetween('invoice_date', [$startDate, $endDate])
            ->where('status', 'paid')
            ->groupBy('date')
            ->orderBy('date')
            ->get();

        try {
            // Doctor performance
            $doctorPerformance = User::where('role', 'doctor')
                ->withCount(['treatments' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('created_at', [$startDate, $endDate]);
                }])
                ->with(['treatments' => function ($query) use ($startDate, $endDate) {
                    $query->whereBetween('created_at', [$startDate, $endDate])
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
        } catch (\Exception $e) {
            $doctorPerformance = collect();
        }

        // Patient demographics
        $patientDemographics = [
            'by_age_group' => $this->getPatientAgeGroups(),
            'by_gender' => Patient::selectRaw('gender, COUNT(*) as count')
                ->whereNotNull('gender')
                ->groupBy('gender')
                ->get(),
            'by_location' => Patient::selectRaw('address, COUNT(*) as count')
                ->whereNotNull('address')
                ->groupBy('address')
                ->orderBy('count', 'desc')
                ->limit(10)
                ->get(),
        ];

        return compact('treatmentTrends', 'revenueTrends', 'doctorPerformance', 'patientDemographics');
    }

    // Helper methods
    private function getRevenueByMonth(string $startDate, string $endDate): array
    {
        return Billing::selectRaw('YEAR(invoice_date) as year, MONTH(invoice_date) as month, SUM(total) as revenue')
            ->whereBetween('invoice_date', [$startDate, $endDate])
            ->where('status', 'paid')
            ->groupBy('year', 'month')
            ->orderBy('year')
            ->orderBy('month')
            ->get()
            ->map(function ($item) {
                return [
                    'month' => Carbon::create($item->year, $item->month)->format('M Y'),
                    'revenue' => $item->revenue
                ];
            })
            ->pluck('revenue', 'month')
            ->toArray();
    }

    private function getAppointmentsByStatus(string $startDate, string $endDate): array
    {
        return Appointment::selectRaw('status, COUNT(*) as count')
            ->whereBetween('appointment_date', [$startDate, $endDate])
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
    }

    private function getTreatmentsByType(string $startDate, string $endDate): array
    {
        try {
            return Treatment::with('treatmentType')
                ->selectRaw('treatment_type_id, COUNT(*) as count')
                ->whereBetween('created_at', [$startDate, $endDate])
                ->groupBy('treatment_type_id')
                ->get()
                ->mapWithKeys(function ($item) {
                    return [$item->treatmentType->name => $item->count];
                })
                ->toArray();
        } catch (\Exception $e) {
            return [];
        }
    }

    private function getPatientDemographics(): array
    {
        try {
            return [
                'total_patients' => Patient::count(),
                'active_patients' => Patient::where('status', 'active')->count(),
                'male_patients' => Patient::where('gender', 'male')->count(),
                'female_patients' => Patient::where('gender', 'female')->count(),
            ];
        } catch (\Exception $e) {
            // If status column doesn't exist, return basic demographics
            return [
                'total_patients' => Patient::count(),
                'active_patients' => 0,
                'male_patients' => Patient::where('gender', 'male')->count(),
                'female_patients' => Patient::where('gender', 'female')->count(),
            ];
        }
    }

    private function getPatientAgeGroups(): array
    {
        return Patient::selectRaw("
                CASE
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) < 18 THEN 'Under 18'
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 18 AND 30 THEN '18-30'
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 31 AND 50 THEN '31-50'
                    WHEN TIMESTAMPDIFF(YEAR, date_of_birth, CURDATE()) BETWEEN 51 AND 70 THEN '51-70'
                    ELSE 'Over 70'
                END as age_group,
                COUNT(*) as count
            ")
            ->whereNotNull('date_of_birth')
            ->groupBy('age_group')
            ->pluck('count', 'age_group')
            ->toArray();
    }

    private function getDashboardData(string $startDate, string $endDate, $user): array
    {
        return Cache::remember("dashboard.{$startDate}.{$endDate}." . $user->id, 300, function () use ($startDate, $endDate, $user) {
            return $this->getDashboardReport($startDate, $endDate, null, new Request());
        });
    }

    private function applyFilters($user, Request $request)
    {
        // Apply role-based filters
        if ($user->role === 'doctor') {
            // Doctors can only see their own data
            return $request->merge(['doctor_id' => $user->id]);
        }

        return $request;
    }

    private function getAllowedReports($user): array
    {
        $allReports = [
            'dashboard' => 'Dashboard Overview',
            'patients' => 'Patient Reports',
            'appointments' => 'Appointment Reports',
            'treatments' => 'Treatment Reports',
            'billing' => 'Billing & Financial Reports',
            'inventory' => 'Inventory Reports',
            'analytics' => 'Advanced Analytics',
        ];

        if ($user->role === 'admin') {
            return $allReports;
        } elseif ($user->role === 'doctor') {
            return [
                'dashboard' => 'Dashboard Overview',
                'patients' => 'My Patients',
                'appointments' => 'My Appointments',
                'treatments' => 'My Treatments',
                'analytics' => 'My Performance',
            ];
        } elseif ($user->role === 'receptionist') {
            return [
                'dashboard' => 'Dashboard Overview',
                'patients' => 'Patient Reports',
                'appointments' => 'Appointment Reports',
                'billing' => 'Billing Reports',
                'inventory' => 'Inventory Overview',
            ];
        }

        return [];
    }

    private function canAccessReport($user, string $reportType): bool
    {
        $allowedReports = $this->getAllowedReports($user);
        return isset($allowedReports[$reportType]);
    }

    private function exportCsv(array $data, string $type, string $filename): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        $filePath = storage_path('app/' . $filename . '.csv');
        $handle = fopen($filePath, 'w');

        // Write headers based on report type
        switch ($type) {
            case 'patients':
                fputcsv($handle, ['ID', 'Name', 'Phone', 'Email', 'Status', 'Created Date']);
                foreach ($data['patients'] as $patient) {
                    fputcsv($handle, [
                        $patient->id,
                        $patient->name,
                        $patient->phone,
                        $patient->email,
                        $patient->status,
                        $patient->created_at->format('Y-m-d')
                    ]);
                }
                break;

            case 'appointments':
                fputcsv($handle, ['Date', 'Patient', 'Doctor', 'Status', 'Type']);
                foreach ($data['appointments'] as $appointment) {
                    fputcsv($handle, [
                        $appointment->appointment_date,
                        $appointment->patient->name,
                        $appointment->doctor->name,
                        $appointment->status,
                        $appointment->appointment_type
                    ]);
                }
                break;

            // Add more cases for other report types
            default:
                fputcsv($handle, ['Report Type', 'Generated At']);
                fputcsv($handle, [$type, now()->format('Y-m-d H:i:s')]);
        }

        fclose($handle);

        return response()->download($filePath)->deleteFileAfterSend(true);
    }
}
