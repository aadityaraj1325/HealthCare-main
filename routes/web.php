<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\RiskPredictionController;
use App\Http\Controllers\ChatController;
use App\Http\Controllers\EmergencyController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\Admin\HospitalController as AdminHospitalController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // ── DOCTOR ROUTES ──────────────────────────────────────────────────────────
    Route::middleware('role:doctor')->prefix('doctor')->name('doctor.')->group(function () {
        Route::get('/dashboard',    [\App\Http\Controllers\DoctorController::class, 'dashboard'])->name('dashboard');
        Route::get('/patients',     [\App\Http\Controllers\DoctorController::class, 'patients'])->name('patients');
        Route::get('/live-data',    [\App\Http\Controllers\DoctorController::class, 'liveData'])->name('liveData');

        // Appointments
        Route::get('/appointments',                    [AppointmentController::class, 'doctorAppointments'])->name('appointments');
        Route::patch('/appointments/{appointment}',    [AppointmentController::class, 'updateStatus'])->name('appointments.update');

        // Analytics
        Route::get('/analytics',        [AnalyticsController::class, 'doctorView'])->name('analytics');
        Route::get('/analytics/stats',  [AnalyticsController::class, 'doctorStats'])->name('analytics.stats');

        // Chat + File Upload
        Route::get('/chat',                  [ChatController::class, 'doctorView'])->name('chat');
        Route::get('/chat/history/{userId}', [ChatController::class, 'history'])->name('chat.history');
        Route::post('/chat/send',            [ChatController::class, 'send'])->name('chat.send');
        Route::post('/chat/send-file',       [ChatController::class, 'sendFile'])->name('chat.send.file');
        Route::get('/chat/unread',           [ChatController::class, 'unreadCount'])->name('chat.unread');

        // Medical Records (Blockchain)
        Route::get('/records',              [\App\Http\Controllers\MedicalRecordController::class, 'doctorIndex'])->name('records.index');
        Route::post('/records',             [\App\Http\Controllers\MedicalRecordController::class, 'store'])->name('records.store');
        Route::get('/records/verify/{patientId}', [\App\Http\Controllers\MedicalRecordController::class, 'verifyChain'])->name('records.verify');

        // AI Risk Predictions (all patients)
        Route::get('/risk-predictions', [RiskPredictionController::class, 'doctorView'])->name('risk.all');

        // Emergency
        Route::get('/emergencies',                         [EmergencyController::class, 'active'])->name('emergencies');
        Route::patch('/emergencies/{emergency}/resolve',   [EmergencyController::class, 'resolve'])->name('emergency.resolve');
    });

    // ── PATIENT ROUTES ─────────────────────────────────────────────────────────
    Route::middleware('role:patient')->prefix('patient')->name('patient.')->group(function () {
        Route::get('/dashboard',    [\App\Http\Controllers\PatientController::class, 'dashboard'])->name('dashboard');
        Route::get('/live-data',    [\App\Http\Controllers\PatientController::class, 'liveData'])->name('liveData');

        // Appointments
        Route::get('/appointments',  [AppointmentController::class, 'patientAppointments'])->name('appointments');
        Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');

        // Analytics
        Route::get('/analytics',            [AnalyticsController::class, 'patientView'])->name('analytics');
        Route::get('/analytics/vitals',     [AnalyticsController::class, 'vitalsData'])->name('analytics.vitals');

        // AI Risk Prediction
        Route::get('/risk/predict',  [RiskPredictionController::class, 'predict'])->name('risk.predict');
        Route::get('/risk',          [RiskPredictionController::class, 'index'])->name('risk.index');

        // Chat + File Upload
        Route::get('/chat',                  [ChatController::class, 'patientView'])->name('chat');
        Route::get('/chat/history/{userId}', [ChatController::class, 'history'])->name('chat.history');
        Route::post('/chat/send',            [ChatController::class, 'send'])->name('chat.send');
        Route::post('/chat/send-file',       [ChatController::class, 'sendFile'])->name('chat.send.file');
        Route::get('/chat/unread',           [ChatController::class, 'unreadCount'])->name('chat.unread');

        // Medical Records (Blockchain)
        Route::get('/medical-records',              [\App\Http\Controllers\MedicalRecordController::class, 'patientIndex'])->name('medical.records');
        Route::get('/medical-records/verify-chain', [\App\Http\Controllers\MedicalRecordController::class, 'verifyMyChain'])->name('medical.verify');

        // Emergency SOS
        Route::post('/emergency/sos', [EmergencyController::class, 'sos'])->name('emergency.sos');
    });
});

// ── ADMIN (Super Admin) ROUTES ─────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/hospitals',                          [AdminHospitalController::class, 'index'])->name('hospitals.index');
    Route::get('/hospitals/create',                   [AdminHospitalController::class, 'create'])->name('hospitals.create');
    Route::post('/hospitals',                         [AdminHospitalController::class, 'store'])->name('hospitals.store');
    Route::get('/hospitals/{hospital}',               [AdminHospitalController::class, 'show'])->name('hospitals.show');
    Route::patch('/hospitals/{hospital}/status',      [AdminHospitalController::class, 'updateStatus'])->name('hospitals.status');
    Route::patch('/hospitals/{hospital}/plan',        [AdminHospitalController::class, 'updatePlan'])->name('hospitals.plan');
    Route::get('/hospitals/saas-analytics',           [AdminHospitalController::class, 'saasAnalytics'])->name('hospitals.analytics');
});

require __DIR__.'/auth.php';
