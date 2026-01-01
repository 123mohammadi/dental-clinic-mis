<?php

use App\Http\Controllers\Api\V1\{
    PatientController as ApiPatientController,
    AppointmentController as ApiAppointmentController,
    TreatmentController as ApiTreatmentController,
    BillingController as ApiBillingController,
    InventoryController as ApiInventoryController,
    ReportController as ApiReportController
};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// API Version 1
Route::prefix('v1')->middleware('auth:sanctum')->group(function () {

    // Patients API
    Route::middleware(['role:admin,receptionist'])->group(function () {
        Route::apiResource('patients', ApiPatientController::class);
    });

    Route::middleware(['role:doctor'])->group(function () {
        Route::get('patients', [ApiPatientController::class, 'index']);
        Route::get('patients/{patient}', [ApiPatientController::class, 'show']);
    });

    // Appointments API
    Route::middleware(['role:admin,receptionist,doctor'])->group(function () {
        Route::apiResource('appointments', ApiAppointmentController::class);
        Route::post('appointments/{appointment}/mark-completed', [ApiAppointmentController::class, 'markCompleted']);
    });

    Route::middleware(['role:patient'])->group(function () {
        Route::get('appointments', [ApiAppointmentController::class, 'index']);
        Route::get('appointments/{appointment}', [ApiAppointmentController::class, 'show']);
    });

    // Treatments API
    Route::middleware(['role:admin,doctor'])->group(function () {
        Route::get('treatments', [ApiTreatmentController::class, 'index']);
        Route::post('treatments', [ApiTreatmentController::class, 'store']);
        Route::get('treatments/{treatmentId}', [ApiTreatmentController::class, 'show']);
        Route::put('treatments/{treatmentId}', [ApiTreatmentController::class, 'update']);
        Route::delete('treatments/{treatmentId}', [ApiTreatmentController::class, 'destroy']);
        Route::get('patients/{patient}/treatments', [ApiTreatmentController::class, 'patientTreatments']);
        Route::post('treatments/{treatmentId}/prescription', [ApiTreatmentController::class, 'addPrescription']);
    });

    // Billing API
    Route::middleware(['role:admin,receptionist'])->group(function () {
        Route::apiResource('billing', ApiBillingController::class);
        Route::post('billing/{billing}/payment', [ApiBillingController::class, 'recordPayment']);
    });

    // Inventory API
    Route::middleware(['role:admin,receptionist,doctor'])->group(function () {
        Route::get('inventory', [ApiInventoryController::class, 'index']);
        Route::get('inventory/{inventory}', [ApiInventoryController::class, 'show']);
    });

    Route::middleware(['role:admin'])->group(function () {
        Route::post('inventory', [ApiInventoryController::class, 'store']);
        Route::put('inventory/{inventory}', [ApiInventoryController::class, 'update']);
        Route::delete('inventory/{inventory}', [ApiInventoryController::class, 'destroy']);
        Route::post('inventory/{inventory}/adjust-stock', [ApiInventoryController::class, 'adjustStock']);
        Route::post('inventory/{inventory}/record-usage', [ApiInventoryController::class, 'recordUsage']);
    });

    // Reports API
    Route::middleware(['auth'])->group(function () {
        Route::get('reports/dashboard', [ApiReportController::class, 'dashboard']);
        Route::get('reports/export', [ApiReportController::class, 'export']);
    });

    // Health Check
    Route::get('health', function () {
        return response()->json(['status' => 'ok', 'timestamp' => now()]);
    });

});