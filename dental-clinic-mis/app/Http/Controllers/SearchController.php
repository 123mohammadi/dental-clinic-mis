<?php

namespace App\Http\Controllers;

use App\Models\Patient;
use App\Models\Appointment;
use App\Models\Treatment;
use App\Models\Billing;
use App\Models\Inventory;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SearchController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();

        $query = $request->get('q');
        $module = $request->get('module', 'all');
        $filters = $request->get('filters', []);
        $sortBy = $request->get('sort_by', 'created_at');
        $sortOrder = $request->get('sort_order', 'desc');

        $results = [];

        if ($query || !empty($filters)) {
            $results = $this->performSearch($query, $module, $filters, $sortBy, $sortOrder, $user);
        }

        return view('search.index', compact('results', 'query', 'module', 'filters', 'sortBy', 'sortOrder'));
    }

    private function performSearch($query, $module, $filters, $sortBy, $sortOrder, $user)
    {
        $results = [];

        // Search Patients
        if ($module === 'all' || $module === 'patients') {
            $patientQuery = Patient::query();

            if ($query) {
                $patientQuery->where(function ($q) use ($query) {
                    $q->where('name', 'like', "%{$query}%")
                      ->orWhere('email', 'like', "%{$query}%")
                      ->orWhere('phone', 'like', "%{$query}%")
                      ->orWhere('patient_id', 'like', "%{$query}%");
                });
            }

            $this->applyFilters($patientQuery, $filters, 'patients');
            $patientQuery->orderBy($sortBy, $sortOrder);

            $results['patients'] = $patientQuery->paginate(10, ['*'], 'patients_page');
        }

        // Search Appointments
        if ($module === 'all' || $module === 'appointments') {
            $appointmentQuery = Appointment::with(['patient', 'doctor']);

            if ($query) {
                $appointmentQuery->where(function ($q) use ($query) {
                    $q->whereHas('patient', function ($pq) use ($query) {
                        $pq->where('name', 'like', "%{$query}%");
                    })->orWhere('appointment_date', 'like', "%{$query}%");
                });
            }

            $this->applyFilters($appointmentQuery, $filters, 'appointments');
            $appointmentQuery->orderBy($sortBy, $sortOrder);

            $results['appointments'] = $appointmentQuery->paginate(10, ['*'], 'appointments_page');
        }

        // Search Treatments
        if ($module === 'all' || $module === 'treatments') {
            $treatmentQuery = Treatment::with(['patient', 'doctor']);

            if ($query) {
                $treatmentQuery->where(function ($q) use ($query) {
                    $q->whereHas('patient', function ($pq) use ($query) {
                        $pq->where('name', 'like', "%{$query}%");
                    })->orWhere('treatment_date', 'like', "%{$query}%");
                });
            }

            $this->applyFilters($treatmentQuery, $filters, 'treatments');
            $treatmentQuery->orderBy($sortBy, $sortOrder);

            $results['treatments'] = $treatmentQuery->paginate(10, ['*'], 'treatments_page');
        }

        // Search Billings
        if ($module === 'all' || $module === 'billings') {
            $billingQuery = Billing::with(['patient']);

            if ($query) {
                $billingQuery->where(function ($q) use ($query) {
                    $q->whereHas('patient', function ($pq) use ($query) {
                        $pq->where('name', 'like', "%{$query}%");
                    })->orWhere('invoice_number', 'like', "%{$query}%");
                });
            }

            $this->applyFilters($billingQuery, $filters, 'billings');
            $billingQuery->orderBy($sortBy, $sortOrder);

            $results['billings'] = $billingQuery->paginate(10, ['*'], 'billings_page');
        }

        // Search Inventory
        if ($module === 'all' || $module === 'inventory') {
            $inventoryQuery = Inventory::query();

            if ($query) {
                $inventoryQuery->where('name', 'like', "%{$query}%")
                               ->orWhere('sku', 'like', "%{$query}%");
            }

            $this->applyFilters($inventoryQuery, $filters, 'inventory');
            $inventoryQuery->orderBy($sortBy, $sortOrder);

            $results['inventory'] = $inventoryQuery->paginate(10, ['*'], 'inventory_page');
        }

        return $results;
    }

    private function applyFilters($query, $filters, $module)
    {
        if (isset($filters['date_from']) && $filters['date_from']) {
            $query->whereDate('created_at', '>=', $filters['date_from']);
        }

        if (isset($filters['date_to']) && $filters['date_to']) {
            $query->whereDate('created_at', '<=', $filters['date_to']);
        }

        if (isset($filters['status']) && $filters['status']) {
            $query->where('status', $filters['status']);
        }

        // Module-specific filters
        switch ($module) {
            case 'patients':
                if (isset($filters['is_active'])) {
                    $query->where('is_active', $filters['is_active']);
                }
                break;
            case 'appointments':
                if (isset($filters['doctor_id'])) {
                    $query->where('doctor_id', $filters['doctor_id']);
                }
                break;
            case 'treatments':
                if (isset($filters['doctor_id'])) {
                    $query->where('doctor_id', $filters['doctor_id']);
                }
                if (isset($filters['treatment_type_id'])) {
                    $query->where('treatment_type_id', $filters['treatment_type_id']);
                }
                break;
        }
    }

    public function export(Request $request)
    {
        $query = $request->get('q');
        $module = $request->get('module');
        $filters = $request->get('filters', []);

        // Export logic would go here
        // For now, return JSON or redirect
        return response()->json(['message' => 'Export functionality to be implemented']);
    }
}
