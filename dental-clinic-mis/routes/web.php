<?php

use App\Http\Controllers\{
    localeC,
    DashboardController,
    PatientController,
    AppointmentController,
    TreatmentController,
    BillingController,
    PaymentController,
    InventoryController,
    ReportController,
    ProfileController,
    PatientEngagementController,
    UserController,
    PrescriptionController,
    SearchController,
    NotificationController,
    DoctorController,
    DoctorLeaveController,
    DoctorAttendanceController,
    DoctorAttendanceReportController,
    SalaryController,
    SalaryCalculationController,
    SalaryReportController,
    SettingsController,
    AuditLogController,
    ExaminationController,
    LabTestController,
    RevenueController,
    ExpenseController,
    SupplierController,
    EquipmentController,
    MaintenanceController,
    LoanController,
    TrainingController,
    ComplaintController,
    MarketingCampaignController
};
use Illuminate\Support\Facades\Route;

require __DIR__.'/auth.php';

Route::get('/', function () {
    return redirect()->route('login');
});

// Public invoice view
Route::get('/invoice/{invoiceNumber}', function ($invoiceNumber) {
    $billing = \App\Models\Billing::where('invoice_number', $invoiceNumber)->first();

    if (!$billing) {
        abort(404, 'Invoice not found');
    }

    $billing->load(['patient', 'treatment', 'payments']);

    return view('billing.public', compact('billing'));
})->name('invoice.public');

// Test route
Route::get('/test', function () {
    return 'Test route works';
});

Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

// Test treatment edit route
Route::get('/treatments/edit/{treatmentId}', function ($treatmentId) {
    $treatment = \App\Models\Treatment::find($treatmentId);
    if (!$treatment) {
        abort(404, 'Treatment not found.');
    }
    $patient = $treatment->patient;
    if (!$patient) {
        abort(404, 'Patient not found for this treatment.');
    }
    $treatmentTypes = \App\Models\TreatmentType::all();
    $appointments = \App\Models\Appointment::where('patient_id', $patient->id)->get();

    return view('treatments.edit', compact('treatment', 'patient', 'treatmentTypes', 'appointments'));
})->name('treatments.edit');

Route::middleware(['auth'])->group(function () {
    Route::get('/locale/{lang}', [localeC::class, 'switch'])->name('locale.switch');

    // Search
    Route::get('/search', [SearchController::class, 'index'])->name('search.index');
    Route::post('/search/export', [SearchController::class, 'export'])->name('search.export');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::post('/notifications/{notification}/mark-read', [NotificationController::class, 'markAsRead'])->name('notifications.markAsRead');
    Route::post('/notifications/mark-all-read', [NotificationController::class, 'markAllAsRead'])->name('notifications.markAllAsRead');
    Route::delete('/notifications/{notification}', [NotificationController::class, 'destroy'])->name('notifications.destroy');
    Route::get('/api/notifications/unread-count', [NotificationController::class, 'unreadCount'])->name('api.notifications.unreadCount');

    // پروفایل
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Users – Admin only
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('users', UserController::class);
        Route::post('users/{user}/logout-all', [UserController::class, 'logoutAll'])->name('users.logoutAll');
    });

    // Settings – All authenticated users can change theme, Admin can change everything
    Route::middleware(['auth'])->group(function () {
        Route::get('settings', [SettingsController::class, 'index'])->name('settings.index');
        Route::put('settings', [SettingsController::class, 'update'])->name('settings.update');
    });

    // Audit Logs – Admin only
    Route::middleware(['role:admin'])->group(function () {
        Route::get('audit-logs', [AuditLogController::class, 'index'])->name('audit-logs.index');
        Route::get('audit-logs/{auditLog}', [AuditLogController::class, 'show'])->name('audit-logs.show');
    });

    // Doctors – Admin can manage all, Doctors can view their own dashboard
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('doctors', DoctorController::class);
    });

    // Doctor Dashboard – Doctors can access their own dashboard
    Route::middleware(['role:doctor'])->group(function () {
        Route::get('doctor/dashboard', [DoctorController::class, 'dashboard'])->name('doctor.dashboard');
        Route::get('doctors/{doctor}', [DoctorController::class, 'show'])->name('doctors.show');
        Route::get('doctors/{doctor}/edit', [DoctorController::class, 'edit'])->name('doctors.edit');
        Route::put('doctors/{doctor}', [DoctorController::class, 'update'])->name('doctors.update');
    });

    // Doctor Leaves – Admin and Receptionist
    Route::middleware(['role:admin,receptionist'])->group(function () {
        Route::resource('doctor-leaves', DoctorLeaveController::class)->parameters(['doctor-leaves' => 'doctorLeave']);
    });
    
    // Doctor Attendances – Admin can manage all
    Route::middleware(['role:admin'])->group(function () {
        // Custom routes must be defined before resource route to avoid conflicts
        Route::get('doctor-attendances/reports', [DoctorAttendanceController::class, 'reports'])->name('doctor-attendances.reports');
        Route::post('doctor-attendances/{attendance}/approve', [DoctorAttendanceController::class, 'approveAttendance'])->name('doctor-attendances.approve');
        Route::post('doctor-attendances/{attendance}/lock', [DoctorAttendanceController::class, 'lockAttendance'])->name('doctor-attendances.lock');
        Route::post('doctor-attendances/bulk-absent', [DoctorAttendanceController::class, 'bulkMarkAbsent'])->name('doctor-attendances.bulk-absent');
        Route::post('doctor-attendances/send-weekly-summary', [DoctorAttendanceController::class, 'sendWeeklySummary'])->name('doctor-attendances.weekly-summary');
        
        // Resource route (must come after custom routes)
        Route::resource('doctor-attendances', DoctorAttendanceController::class)->parameters(['doctor-attendances' => 'attendance'])->except(['reports']);

        // Enhanced Reports
        Route::get('doctor-attendance-reports', [DoctorAttendanceReportController::class, 'index'])->name('doctor-attendance-reports.index');
        Route::get('doctor-attendance-reports/generate', [DoctorAttendanceReportController::class, 'generate'])->name('doctor-attendance-reports.generate');
        Route::get('doctor-attendance-reports/dashboard', [DoctorAttendanceReportController::class, 'dashboard'])->name('doctor-attendance-reports.dashboard');
    });

    // Doctor Attendance Dashboard – Doctors can access their own
    Route::middleware(['role:doctor'])->group(function () {
        Route::get('doctor/attendance/dashboard', [DoctorAttendanceController::class, 'dashboard'])->name('doctor.attendance.dashboard');
    });

    // API routes for check-in/check-out
    Route::middleware(['auth'])->group(function () {
        Route::post('api/doctor-attendances/check-in', [DoctorAttendanceController::class, 'checkIn'])->name('api.doctor-attendances.checkIn');
        Route::post('api/doctor-attendances/check-out', [DoctorAttendanceController::class, 'checkOut'])->name('api.doctor-attendances.checkOut');
        Route::post('api/doctor-attendances/mark-leave', [DoctorAttendanceController::class, 'markLeave'])->name('api.doctor-attendances.markLeave');
    });

    // Doctor Salaries – Admin only
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('salaries', SalaryController::class);
        Route::get('salaries/{salary}/procedures', [SalaryController::class, 'procedures'])->name('salaries.procedures');
        Route::post('salaries/{salary}/procedures', [SalaryController::class, 'storeProcedure'])->name('salaries.procedures.store');
        Route::put('salaries/procedures/{procedure}', [SalaryController::class, 'updateProcedure'])->name('salaries.procedures.update');
        Route::delete('salaries/procedures/{procedure}', [SalaryController::class, 'destroyProcedure'])->name('salaries.procedures.destroy');
    });

    // Salary Calculations – Admin only
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('salary-calculations', SalaryCalculationController::class)->parameters(['salary-calculations' => 'calculation']);
        Route::match(['GET', 'POST'], 'salary-calculations/{calculation}/approve', [SalaryCalculationController::class, 'approve'])->name('salary-calculations.approve');
        Route::match(['GET', 'POST'], 'salary-calculations/{calculation}/recalculate', [SalaryCalculationController::class, 'recalculate'])->name('salary-calculations.recalculate');
        Route::post('salary-calculations/preview', [SalaryCalculationController::class, 'preview'])->name('salary-calculations.preview');
        Route::post('salary-calculations/bulk-calculate', [SalaryCalculationController::class, 'bulkCalculate'])->name('salary-calculations.bulk-calculate');
    });

    // Salary Reports – Admin only
    Route::middleware(['role:admin'])->group(function () {
        Route::get('salary-reports', [SalaryReportController::class, 'index'])->name('salary-reports.index');
        Route::get('salary-reports/doctor/{doctor}', [SalaryReportController::class, 'doctorHistory'])->name('salary-reports.doctor');
        Route::post('salary-reports/monthly', [SalaryReportController::class, 'monthlyReport'])->name('salary-reports.monthly');
        Route::get('salary-reports/yearly', [SalaryReportController::class, 'yearlyReport'])->name('salary-reports.yearly');
        Route::match(['GET', 'POST'], 'salary-reports/export', [SalaryReportController::class, 'export'])->name('salary-reports.export');

        // Backward compatibility routes for salary reports export
        Route::get('salary-reports/export/excel', function (\Illuminate\Http\Request $request) {
            return app(SalaryReportController::class)->export($request->merge(['format' => 'excel']));
        })->name('salary-reports.export.excel');

        Route::get('salary-reports/export/pdf', function (\Illuminate\Http\Request $request) {
            return app(SalaryReportController::class)->export($request->merge(['format' => 'pdf']));
        })->name('salary-reports.export.pdf');
        Route::get('salary-calculations/{calculation}/payslip', [SalaryReportController::class, 'payslip'])->name('salary-calculations.payslip');
    });
    
    // Patients – Admin, Receptionist and Patient (view), Doctor (view only)
    Route::middleware(['auth'])->group(function () {
        Route::resource('patients', PatientController::class);
    });

    // Doctor can view patients
    Route::middleware(['role:doctor'])->group(function () {
        Route::get('patients', [PatientController::class, 'index'])->name('patients.index');
        Route::get('patients/{patient}', [PatientController::class, 'show'])->name('patients.show');
    });

    // Appointments – Admin, Receptionist او Doctor
    // Temporarily removed role middleware for testing
    Route::middleware(['auth'])->group(function () {
        Route::resource('appointments', AppointmentController::class);
        Route::post('appointments/{appointment}/mark-completed', [AppointmentController::class, 'markCompleted'])->name('appointments.markCompleted');

        // Temporary route to book the appointment
        Route::get('/book-appointment-test', function () {
            $patient = \App\Models\Patient::firstOrCreate(
                ['phone' => '7763082944'],
                ['name' => 'John', 'status' => 'active']
            );

            // Use the currently logged-in doctor
            $doctor = \Illuminate\Support\Facades\Auth::user();
            $treatmentType = \App\Models\TreatmentType::where('name', 'کراؤن (Crown)')->first();

            if ($doctor && $doctor->role === 'doctor' && $treatmentType) {
                $appointment = \App\Models\Appointment::create([
                    'patient_id' => $patient->id,
                    'doctor_id' => $doctor->id,
                    'appointment_date' => '2025-12-27',
                    'start_time' => '05:01',
                    'end_time' => '06:01',
                    'treatment_type_id' => $treatmentType->id,
                    'appointment_type' => 'initial_examination',
                    'notes' => '',
                    'status' => 'scheduled',
                ]);

                return redirect()->route('appointments.index')->with('success', 'Appointment booked successfully!');
            }

            return 'Doctor or treatment type not found, or user is not a doctor';
        })->name('book.appointment.test');
    });

    // Patients can view their own appointments
    Route::middleware(['role:patient'])->group(function () {
        Route::get('appointments', [AppointmentController::class, 'index'])->name('appointments.index');
        Route::get('appointments/{appointment}', [AppointmentController::class, 'show'])->name('appointments.show');
    });

    // Treatments – یوازې Doctor او Admin
    // Temporarily removed middleware for testing
    Route::get('/treatments', [TreatmentController::class, 'index'])
        ->name('treatments.index');

    Route::get('/patients/{patient}/treatments/create', [TreatmentController::class, 'create'])
        ->name('treatments.create');

    Route::post('/patients/{patient}/treatments', [TreatmentController::class, 'store'])
        ->name('treatments.store');

    Route::get('/treatments/{treatmentId}', [TreatmentController::class, 'show'])
        ->name('treatments.show');


    Route::put('/treatments/{treatmentId}', [TreatmentController::class, 'update'])
        ->name('treatments.update');

    Route::delete('/treatments/{treatmentId}', [TreatmentController::class, 'destroy'])
        ->name('treatments.destroy');

    // New routes for enhanced functionality
    Route::get('/patients/{patient}/treatments/timeline', [TreatmentController::class, 'timeline'])
        ->name('treatments.timeline');

    Route::get('/patients/{patient}/treatments/export-pdf', [TreatmentController::class, 'exportPdf'])
        ->name('treatments.export.pdf');

    Route::get('/treatments/follow-up-reminders', [TreatmentController::class, 'followUpReminders'])
        ->name('treatments.follow_up_reminders');

    // Prescriptions
    Route::middleware(['role:admin,doctor'])->group(function () {
        Route::resource('patients.prescriptions', PrescriptionController::class)->parameters(['prescriptions' => 'prescription']);
        Route::get('patients/{patient}/prescriptions/{prescription}/print', [PrescriptionController::class, 'print'])->name('patients.prescriptions.print');
    });

    // Billing & Payments – Admin او Receptionist
    Route::middleware(['role:admin,receptionist'])->group(function () {
        Route::resource('billing', BillingController::class);

        Route::post('/billing/{billing}/payment', [BillingController::class, 'recordPayment'])
            ->name('billing.payment');

        Route::get('/billing/{billing}/pdf', [BillingController::class, 'pdf'])
            ->name('billing.pdf');

        Route::get('/billing/{billing}/excel', [BillingController::class, 'excel'])
            ->name('billing.excel');
    });

    // Inventory – Admin, Receptionist and Doctor
    Route::middleware(['role:admin,receptionist,doctor'])->group(function () {
        Route::get('inventory', [InventoryController::class, 'index'])->name('inventory.index');
        Route::get('inventory/create', [InventoryController::class, 'create'])->name('inventory.create');
        Route::post('inventory', [InventoryController::class, 'store'])->name('inventory.store');
        Route::get('inventory/{inventory}', [InventoryController::class, 'show'])->name('inventory.show');
        Route::get('inventory/{inventory}/edit', [InventoryController::class, 'edit'])->name('inventory.edit');
        Route::put('inventory/{inventory}', [InventoryController::class, 'update'])->name('inventory.update');
        Route::delete('inventory/{inventory}', [InventoryController::class, 'destroy'])->name('inventory.destroy');

        // Additional inventory operations
        Route::post('inventory/{inventory}/adjust-stock', [InventoryController::class, 'adjustStock'])->name('inventory.adjust');
        Route::post('inventory/{inventory}/record-usage', [InventoryController::class, 'recordUsage'])->name('inventory.recordUsage');
        Route::post('inventory/{inventory}/generate-barcode', [InventoryController::class, 'generateBarcode'])->name('inventory.generateBarcode');
        Route::post('inventory/{inventory}/generate-qr-code', [InventoryController::class, 'generateQrCode'])->name('inventory.generateQrCode');
        Route::post('inventory/bulk-update', [InventoryController::class, 'bulkUpdate'])->name('inventory.bulkUpdate');

        // Reports and alerts
        Route::get('inventory/alerts', [InventoryController::class, 'alerts'])->name('inventory.alerts');
        Route::get('inventory/reports', [InventoryController::class, 'reports'])->name('inventory.reports');
    });

    // API routes for inventory
    Route::middleware(['auth'])->group(function () {
        Route::post('api/inventory/scan-barcode', [InventoryController::class, 'scanBarcode'])->name('api.inventory.scanBarcode');
        Route::get('api/inventory/dashboard-data', [InventoryController::class, 'dashboardData'])->name('api.inventory.dashboardData');
    });

    // Reports – Role-based access
    Route::middleware(['auth'])->group(function () {
        Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');
        Route::get('/reports/dashboard', [ReportController::class, 'dashboard'])->name('reports.dashboard');
        Route::get('/reports/export', [ReportController::class, 'export'])->name('reports.export');

        // Backward compatibility routes for existing view
        Route::get('/reports/export/pdf', function (\Illuminate\Http\Request $request) {
            return app(ReportController::class)->export($request->merge(['format' => 'pdf']));
        })->name('reports.export.pdf');

        Route::get('/reports/export/csv', function (\Illuminate\Http\Request $request) {
            return app(ReportController::class)->export($request->merge(['format' => 'csv']));
        })->name('reports.export.csv');

        // API endpoints for real-time data
        Route::get('/api/reports/dashboard-data', [ReportController::class, 'dashboard'])->name('api.reports.dashboard');
    });

    // د ټولو لپاره شریک لارې
    Route::get('/patients/{patient}/history', [PatientController::class, 'history'])
        ->name('patients.history')
        ->middleware(['role:admin,receptionist,doctor']);

    // === د ژبې بدلولو route – دلته دننه کړئ (د auth group دننه) ===
    Route::post('/language/{locale}', function ($locale) {
        if (in_array($locale, ['en', 'ps'])) {
            session(['locale' => $locale]);
            app()->setLocale($locale); // فوري پلي کول
        }
        return redirect()->back();
    })->name('language.switch');

    // Patient Engagement & Follow-Up
    Route::middleware(['role:admin,receptionist,patient'])->group(function () {
        // Dashboard overview
        Route::get('/patient-engagement', [PatientEngagementController::class, 'index'])->name('patient-engagement.index');

        // Appointment Reminders
        Route::get('/patient-engagement/reminders', [PatientEngagementController::class, 'reminders'])->name('patient-engagement.reminders');
        Route::get('/patient-engagement/reminders/create', [PatientEngagementController::class, 'createReminder'])->name('patient-engagement.reminders.create');
        Route::post('/patient-engagement/reminders', [PatientEngagementController::class, 'storeReminder'])->name('patient-engagement.reminders.store');
        Route::get('/patient-engagement/reminders/{reminder}', [PatientEngagementController::class, 'showReminder'])->name('patient-engagement.reminders.show');
        Route::get('/patient-engagement/reminders/{reminder}/edit', [PatientEngagementController::class, 'editReminder'])->name('patient-engagement.reminders.edit');
        Route::put('/patient-engagement/reminders/{reminder}', [PatientEngagementController::class, 'updateReminder'])->name('patient-engagement.reminders.update');
        Route::delete('/patient-engagement/reminders/{reminder}', [PatientEngagementController::class, 'destroyReminder'])->name('patient-engagement.reminders.destroy');
        Route::post('/patient-engagement/reminders/{reminder}/send', [PatientEngagementController::class, 'sendReminder'])->name('patient-engagement.reminders.send');

        // Treatment Follow-ups
        Route::get('/patient-engagement/follow-ups', [PatientEngagementController::class, 'followUps'])->name('patient-engagement.follow-ups');
        Route::get('/patient-engagement/follow-ups/create', [PatientEngagementController::class, 'createFollowUp'])->name('patient-engagement.follow-ups.create');
        Route::post('/patient-engagement/follow-ups', [PatientEngagementController::class, 'storeFollowUp'])->name('patient-engagement.follow-ups.store');
        Route::get('/patient-engagement/follow-ups/{followUp}', [PatientEngagementController::class, 'showFollowUp'])->name('patient-engagement.follow-ups.show');
        Route::get('/patient-engagement/follow-ups/{followUp}/edit', [PatientEngagementController::class, 'editFollowUp'])->name('patient-engagement.follow-ups.edit');
        Route::put('/patient-engagement/follow-ups/{followUp}', [PatientEngagementController::class, 'updateFollowUp'])->name('patient-engagement.follow-ups.update');
        Route::delete('/patient-engagement/follow-ups/{followUp}', [PatientEngagementController::class, 'destroyFollowUp'])->name('patient-engagement.follow-ups.destroy');

        // Patient Reviews
        Route::get('/patient-engagement/reviews', [PatientEngagementController::class, 'reviews'])->name('patient-engagement.reviews');
        Route::get('/patient-engagement/reviews/create', [PatientEngagementController::class, 'createReview'])->name('patient-engagement.reviews.create');
        Route::post('/patient-engagement/reviews', [PatientEngagementController::class, 'storeReview'])->name('patient-engagement.reviews.store');
        Route::get('/patient-engagement/reviews/{review}', [PatientEngagementController::class, 'showReview'])->name('patient-engagement.reviews.show');
        Route::get('/patient-engagement/reviews/{review}/edit', [PatientEngagementController::class, 'editReview'])->name('patient-engagement.reviews.edit');
        Route::put('/patient-engagement/reviews/{review}', [PatientEngagementController::class, 'updateReview'])->name('patient-engagement.reviews.update');
        Route::delete('/patient-engagement/reviews/{review}', [PatientEngagementController::class, 'destroyReview'])->name('patient-engagement.reviews.destroy');
        Route::post('/patient-engagement/reviews/{review}/respond', [PatientEngagementController::class, 'respondToReview'])->name('patient-engagement.reviews.respond');

        // Health Messages
        Route::get('/patient-engagement/health-messages', [PatientEngagementController::class, 'healthMessages'])->name('patient-engagement.health-messages');
        Route::get('/patient-engagement/health-messages/create', [PatientEngagementController::class, 'createHealthMessage'])->name('patient-engagement.health-messages.create');
        Route::post('/patient-engagement/health-messages', [PatientEngagementController::class, 'storeHealthMessage'])->name('patient-engagement.health-messages.store');
        Route::get('/patient-engagement/health-messages/{message}', [PatientEngagementController::class, 'showHealthMessage'])->name('patient-engagement.health-messages.show');
        Route::get('/patient-engagement/health-messages/{message}/edit', [PatientEngagementController::class, 'editHealthMessage'])->name('patient-engagement.health-messages.edit');
        Route::put('/patient-engagement/health-messages/{message}', [PatientEngagementController::class, 'updateHealthMessage'])->name('patient-engagement.health-messages.update');
        Route::delete('/patient-engagement/health-messages/{message}', [PatientEngagementController::class, 'destroyHealthMessage'])->name('patient-engagement.health-messages.destroy');

        // Loyalty Program
        Route::get('/patient-engagement/loyalty', [PatientEngagementController::class, 'loyaltyDashboard'])->name('patient-engagement.loyalty-dashboard');
        Route::get('/patient-engagement/loyalty/create', [PatientEngagementController::class, 'createLoyalty'])->name('patient-engagement.loyalty.create');
        Route::post('/patient-engagement/loyalty', [PatientEngagementController::class, 'storeLoyalty'])->name('patient-engagement.loyalty.store');
        Route::get('/patient-engagement/loyalty/{loyalty}', [PatientEngagementController::class, 'showLoyalty'])->name('patient-engagement.loyalty.show');
        Route::get('/patient-engagement/loyalty/{loyalty}/edit', [PatientEngagementController::class, 'editLoyalty'])->name('patient-engagement.loyalty.edit');
        Route::put('/patient-engagement/loyalty/{loyalty}', [PatientEngagementController::class, 'updateLoyalty'])->name('patient-engagement.loyalty.update');
        Route::delete('/patient-engagement/loyalty/{loyalty}', [PatientEngagementController::class, 'destroyLoyalty'])->name('patient-engagement.loyalty.destroy');
        Route::match(['POST', 'PATCH'], '/patient-engagement/loyalty/{loyalty}/update-tier', [PatientEngagementController::class, 'updateLoyaltyTier'])->name('patient-engagement.loyalty.update-tier');

        // Missed Appointments
        Route::get('/patient-engagement/missed-appointments', [PatientEngagementController::class, 'missedAppointments'])->name('patient-engagement.missed-appointments');
        Route::post('/patient-engagement/missed-appointments/reschedule', [PatientEngagementController::class, 'rescheduleAppointment'])->name('patient-engagement.missed-appointments.reschedule');
    });

    // API Routes for dynamic data loading
    Route::get('/api/patients/{patient}/treatments', function (\App\Models\Patient $patient) {
        return $patient->treatments()
            ->with(['treatmentType', 'doctor'])
            ->whereDoesntHave('billing')
            ->get()
            ->map(function ($treatment) {
                return [
                    'id' => $treatment->id,
                    'treatment_type' => $treatment->treatmentType,
                    'doctor' => $treatment->doctor,
                    'treatment_date' => $treatment->treatment_date->format('M j, Y'),
                    'cost' => $treatment->cost,
                ];
            });
    })->middleware(['role:admin,receptionist']);

    // New Modules Routes

    // Examinations - Admin and Doctor
    Route::middleware(['role:admin,doctor'])->group(function () {
        Route::resource('examinations', ExaminationController::class);
    });

    // Lab Tests - Admin, Doctor, Receptionist
    Route::middleware(['role:admin,doctor,receptionist'])->group(function () {
        Route::resource('lab-tests', LabTestController::class)->parameters(['lab-tests' => 'labTest']);
    });

    // Revenue - Admin only
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('revenues', RevenueController::class);
    });

    // Expenses - Admin only
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('expenses', ExpenseController::class);
    });

    // Suppliers - Admin, Receptionist
    Route::middleware(['role:admin,receptionist'])->group(function () {
        Route::resource('suppliers', SupplierController::class);
    });

    // Equipment - Admin, Receptionist
    Route::middleware(['role:admin,receptionist'])->group(function () {
        Route::resource('equipment', EquipmentController::class);
        Route::get('equipment/{equipment}/maintenance', [EquipmentController::class, 'maintenanceHistory'])->name('equipment.maintenance');
    });

    // Maintenance - Admin, Receptionist
    Route::middleware(['role:admin,receptionist'])->group(function () {
        Route::resource('maintenance', MaintenanceController::class);
    });

    // Loans - Admin, Receptionist
    Route::middleware(['role:admin,receptionist'])->group(function () {
        Route::resource('loans', LoanController::class);
    });

    // Training - Admin only
    Route::middleware(['role:admin'])->group(function () {
        Route::resource('trainings', TrainingController::class);
    });

    // Complaints - Admin, Receptionist
    Route::middleware(['role:admin,receptionist'])->group(function () {
        Route::resource('complaints', ComplaintController::class);
        Route::post('complaints/{complaint}/resolve', [ComplaintController::class, 'resolve'])->name('complaints.resolve');
    });

    // Marketing Campaigns - Admin, Receptionist
    Route::middleware(['role:admin,receptionist'])->group(function () {
        Route::resource('marketing-campaigns', MarketingCampaignController::class)->parameters(['marketing-campaigns' => 'marketingCampaign']);
    });
});