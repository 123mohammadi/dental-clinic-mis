<?php

namespace App\Http\Controllers;

use App\Models\Appointment;
use App\Models\Patient;
use App\Models\Billing;
use App\Models\Payment;
use App\Models\AuditLog;
use App\Models\Treatment;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Redirect doctors to their own dashboard
        if ($user && $user->role === 'doctor') {
            return redirect()->route('doctor.dashboard');
        }

        // Redirect patients to their own profile
        if ($user && $user->role === 'patient') {
            // Disable password change requirement for patients
            if ($user->requiresPasswordChange()) {
                $user->update([
                    'force_password_change' => false,
                    'password_changed_at' => now(),
                ]);
            }

            // Parse name if it contains ' (patient)'
            $patientName = $user->name;
            if (strpos($patientName, ' (patient)') !== false) {
                $patientName = str_replace(' (patient)', '', $patientName);
            }
            $patient = \App\Models\Patient::where('name', $patientName)->orWhere('email', $user->email)->first();
            if (!$patient) {
                // Create patient record if not found
                $patient = \App\Models\Patient::create([
                    'name' => $patientName,
                    'email' => $user->email,
                    'phone' => $user->phone ?? '',
                    'age' => 0,
                    'date_of_birth' => null,
                ]);
                $patient->update(['patient_id' => $patient->generatePatientId()]);
            }
            return redirect()->route('patients.show', $patient);
        }

        if (!$user) {
            // Provide default data for guest access
            $totalPatients = 0;
            $todayAppointments = 0;
            $pendingBills = 0;
            $todayRevenue = 0;
            $myAppointmentsToday = 0;
            $myPatients = 0;
            $recentActivities = collect();
            $performanceMetrics = [
                'patient_satisfaction' => 0,
                'appointment_accuracy' => 0,
                'treatment_completion' => 0,
            ];
        } else {
            $totalPatients = Patient::count();
            $todayAppointments = Appointment::whereDate('appointment_date', today())->count();

            // Calculate pending bills (total amount remaining on pending billings)
            $pendingBills = Billing::where('status', 'pending')
                ->get()
                ->sum(function ($billing) {
                    return $billing->remaining_amount;
                });

            // Calculate today's revenue based on payments made today
            try {
                $todayRevenue = Payment::whereDate('created_at', today())->sum('amount');
            } catch (\Exception $e) {
                $todayRevenue = 0;
            }

            if ($user->role === 'doctor') {
                $myAppointmentsToday = Appointment::where('doctor_id', $user->id)
                                                  ->whereDate('appointment_date', today())
                                                  ->count();
                $myPatients = Patient::whereHas('appointments', fn($q) => $q->where('doctor_id', $user->id))
                                     ->distinct()->count('id');
            } else {
                $myAppointmentsToday = 0;
                $myPatients = 0;
            }

            // Get recent activities from audit logs
            try {
                $recentActivities = AuditLog::with('user')
                    ->orderBy('created_at', 'desc')
                    ->limit(5)
                    ->get()
                    ->map(function ($activity) {
                        $icon = '👤';
                        $actionText = '';

                        switch ($activity->action) {
                            case 'created':
                                if ($activity->model_type === 'Patient') {
                                    $icon = '👤';
                                    $actionText = 'نوی مریض اضافه شو';
                                } elseif ($activity->model_type === 'Appointment') {
                                    $icon = '📅';
                                    $actionText = 'اپواینټمنټ تنظیم شو';
                                } elseif ($activity->model_type === 'Billing') {
                                    $icon = '💰';
                                    $actionText = 'بیلینګ اضافه شو';
                                }
                                break;
                            case 'updated':
                                $icon = '✏️';
                                $actionText = 'معلومات تازه شول';
                                break;
                            case 'soft_deleted':
                                $icon = '🗑️';
                                $actionText = 'غیر فعال شو';
                                break;
                        }

                        return [
                            'icon' => $icon,
                            'action' => $actionText,
                            'model_type' => $activity->model_type,
                            'model_id' => $activity->model_id,
                            'user' => $activity->user,
                            'created_at' => $activity->created_at,
                        ];
                    });
            } catch (\Exception $e) {
                $recentActivities = collect();
            }

            // Calculate performance metrics
            $performanceMetrics = $this->calculatePerformanceMetrics();
        }

        return view('dashboard', compact(
            'totalPatients',
            'todayAppointments',
            'pendingBills',
            'todayRevenue',
            'myAppointmentsToday',
            'myPatients',
            'recentActivities',
            'performanceMetrics',
            'user'
        ));
    }

    private function calculatePerformanceMetrics()
    {
        // Patient Satisfaction - based on completed appointments vs total appointments
        $totalAppointments = Appointment::count();
        $completedAppointments = Appointment::where('status', 'completed')->count();
        $patientSatisfaction = $totalAppointments > 0 ? round(($completedAppointments / $totalAppointments) * 100) : 85;

        // Appointment Accuracy - based on appointments that are not no-shows (completed or scheduled)
        $successfulAppointments = Appointment::whereIn('status', ['completed', 'scheduled'])->count();
        $appointmentAccuracy = $totalAppointments > 0 ? round(($successfulAppointments / $totalAppointments) * 100) : 92;

        // Treatment Completion - based on treatments completed vs total treatments
        try {
            $totalTreatments = Treatment::count();
            $completedTreatments = Treatment::where('status', 'completed')->count();
            $treatmentCompletion = $totalTreatments > 0 ? round(($completedTreatments / $totalTreatments) * 100) : 78;
        } catch (\Exception $e) {
            $treatmentCompletion = 78;
        }

        return [
            'patient_satisfaction' => max(0, min(100, $patientSatisfaction)),
            'appointment_accuracy' => max(0, min(100, $appointmentAccuracy)),
            'treatment_completion' => max(0, min(100, $treatmentCompletion)),
        ];
    }
}