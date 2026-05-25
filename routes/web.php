<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BillingController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\DoctorController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PatientController;
use Illuminate\Support\Facades\Route;

// Public routes
Route::get('/', function () {
    return redirect()->route('login');
});

// Auth routes (Breeze handles login/register already)
// Add custom auth routes
Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'])->name('dashboard');

    // Profile
    Route::get('/profile', [AuthController::class, 'profile'])->name('profile');
    Route::put('/profile', [AuthController::class, 'updateProfile'])->name('profile.update');

    // Notifications
    Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
    Route::patch('/notifications/{id}/read', [NotificationController::class, 'markAsRead'])->name('notifications.read');
    Route::post('/notifications/read-all', [NotificationController::class, 'markAllAsRead'])->name('notifications.readAll');
    Route::delete('/notifications/{id}', [NotificationController::class, 'destroy'])->name('notifications.destroy');

    // Appointments (all roles)
    Route::get('/appointments', [AppointmentController::class, 'index'])->name('appointments.index');
    Route::get('/appointments/today', [AppointmentController::class, 'today'])->name('appointments.today');
    Route::get('/appointments/create', [AppointmentController::class, 'create'])->name('appointments.create');
    Route::post('/appointments', [AppointmentController::class, 'store'])->name('appointments.store');
    Route::get('/appointments/{id}', [AppointmentController::class, 'show'])->name('appointments.show');
    Route::get('/appointments/{id}/edit', [AppointmentController::class, 'edit'])->name('appointments.edit');
    Route::put('/appointments/{id}', [AppointmentController::class, 'update'])->name('appointments.update');
    Route::delete('/appointments/{id}', [AppointmentController::class, 'destroy'])->name('appointments.destroy');

    // Admin routes
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/users', [AdminController::class, 'users'])->name('users.index');
        Route::get('/users/create', [AdminController::class, 'createUser'])->name('users.create');
        Route::post('/users', [AdminController::class, 'storeUser'])->name('users.store');
        Route::get('/users/{id}', [AdminController::class, 'showUser'])->name('users.show');
        Route::get('/users/{id}/edit', [AdminController::class, 'editUser'])->name('users.edit');
        Route::put('/users/{id}', [AdminController::class, 'updateUser'])->name('users.update');
        Route::delete('/users/{id}', [AdminController::class, 'deactivateUser'])->name('users.deactivate');
        Route::patch('/users/{id}/toggle-status', [AdminController::class, 'toggleStatus'])->name('users.toggleStatus');
        Route::get('/reports/revenue', [AdminController::class, 'revenueReport'])->name('reports.revenue');
        Route::get('/reports/appointments', [AdminController::class, 'appointmentReport'])->name('reports.appointments');
    });

    // Department routes (admin)
    Route::middleware(['role:admin'])->prefix('departments')->name('departments.')->group(function () {
        Route::get('/', [DepartmentController::class, 'index'])->name('index');
        Route::get('/create', [DepartmentController::class, 'create'])->name('create');
        Route::post('/', [DepartmentController::class, 'store'])->name('store');
        Route::get('/{id}', [DepartmentController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [DepartmentController::class, 'edit'])->name('edit');
        Route::put('/{id}', [DepartmentController::class, 'update'])->name('update');
        Route::patch('/{id}/beds', [DepartmentController::class, 'updateBeds'])->name('updateBeds');
        Route::delete('/{id}', [DepartmentController::class, 'destroy'])->name('destroy');
    });

    // Doctor routes
    Route::middleware(['role:doctor'])->prefix('doctor')->name('doctor.')->group(function () {
        Route::get('/dashboard', [DoctorController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [DoctorController::class, 'profile'])->name('profile');
        Route::put('/profile', [DoctorController::class, 'updateProfile'])->name('profile.update');
        Route::get('/stats', [DoctorController::class, 'stats'])->name('stats');
        Route::get('/appointments', [DoctorController::class, 'appointments'])->name('appointments');
        Route::patch('/appointments/{id}/status', [DoctorController::class, 'updateAppointmentStatus'])->name('appointments.status');
        Route::get('/patients', [DoctorController::class, 'patients'])->name('patients');
        Route::get('/patients/{id}', [DoctorController::class, 'showPatient'])->name('patients.show');
        Route::get('/prescriptions', [DoctorController::class, 'prescriptions'])->name('prescriptions');
        Route::get('/prescriptions/create', [DoctorController::class, 'createPrescription'])->name('prescriptions.create');
        Route::post('/prescriptions', [DoctorController::class, 'storePrescription'])->name('prescriptions.store');
        Route::get('/prescriptions/patient/{patientId}', [DoctorController::class, 'patientPrescriptions'])->name('prescriptions.patient');
        Route::get('/medical-records', [DoctorController::class, 'medicalRecords'])->name('medical-records');
        Route::get('/medical-records/create', [DoctorController::class, 'createMedicalRecord'])->name('medical-records.create');
        Route::post('/medical-records', [DoctorController::class, 'storeMedicalRecord'])->name('medical-records.store');
        Route::get('/medical-records/patient/{patientId}', [DoctorController::class, 'patientMedicalRecords'])->name('medical-records.patient');
    });

    // Patient routes
    Route::middleware(['role:patient'])->prefix('patient')->name('patient.')->group(function () {
        Route::get('/dashboard', [PatientController::class, 'dashboard'])->name('dashboard');
        Route::get('/profile', [PatientController::class, 'profile'])->name('profile');
        Route::put('/profile', [PatientController::class, 'updateProfile'])->name('profile.update');
        Route::get('/stats', [PatientController::class, 'stats'])->name('stats');
        Route::get('/appointments', [PatientController::class, 'appointments'])->name('appointments');
        Route::get('/appointments/create', [PatientController::class, 'createAppointment'])->name('appointments.create');
        Route::post('/appointments', [PatientController::class, 'storeAppointment'])->name('appointments.store');
        Route::patch('/appointments/{id}/cancel', [PatientController::class, 'cancelAppointment'])->name('appointments.cancel');
        Route::get('/medical-history', [PatientController::class, 'medicalHistory'])->name('medical-history');
        Route::get('/prescriptions', [PatientController::class, 'prescriptions'])->name('prescriptions');
        Route::get('/bills', [PatientController::class, 'bills'])->name('bills');
        Route::get('/doctors', [PatientController::class, 'availableDoctors'])->name('doctors');
    });

    // Billing routes
    Route::middleware(['role:admin,receptionist'])->prefix('billing')->name('billing.')->group(function () {
        Route::get('/', [BillingController::class, 'index'])->name('index');
        Route::get('/create', [BillingController::class, 'create'])->name('create');
        Route::post('/', [BillingController::class, 'store'])->name('store');
        Route::get('/{id}', [BillingController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [BillingController::class, 'edit'])->name('edit');
        Route::put('/{id}', [BillingController::class, 'update'])->name('update');
    });

    // Payment routes
    Route::post('/billing/pay', [BillingController::class, 'processPayment'])->name('billing.pay');
    Route::get('/payments', [BillingController::class, 'payments'])->name('payments.index');
});
