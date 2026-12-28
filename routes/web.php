<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\Patient\AppointmentController as PatientAppointmentController;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\Staff\ScheduleController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/about', [PublicController::class, 'about'])->name('about');
Route::get('/services', [PublicController::class, 'services'])->name('services');
Route::get('/contact', [PublicController::class, 'contact'])->name('contact');
Route::get('/services/{service}/book', [PublicController::class, 'book'])->name('services.book');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.submit');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.submit');
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('role:doctor')->prefix('doctor')->name('doctor.')->group(function () {
    Route::get('/dashboard', [ScheduleController::class, 'doctorDashboard'])->name('dashboard');
    Route::patch('/appointments/{appointment}/status', [ScheduleController::class, 'updateStatus'])->name('appointments.status');
});

Route::middleware('role:admin,receptionist')->prefix('staff')->name('staff.')->group(function () {
    Route::get('/dashboard', [ScheduleController::class, 'adminDashboard'])->name('dashboard');
    Route::get('/profile', [ScheduleController::class, 'editProfile'])->name('profile.edit');
    Route::patch('/profile', [ScheduleController::class, 'updateProfile'])->name('profile.update');
    Route::post('/admins', [ScheduleController::class, 'storeAdmin'])->name('admins.store');
    Route::post('/slots', [ScheduleController::class, 'storeSlot'])->name('slots.store');
    Route::patch('/slots/{slot}/toggle', [ScheduleController::class, 'toggleSlot'])->name('slots.toggle');
    Route::patch('/appointments/{appointment}/status', [ScheduleController::class, 'updateStatus'])->name('appointments.status');
    Route::get('/appointments/export-csv', [ScheduleController::class, 'exportCsv'])->name('appointments.export.csv');
    Route::get('/appointments/print', [ScheduleController::class, 'printReport'])->name('appointments.print');
});

// Placeholder role routes so redirects in Stage 2 work immediately; expanded in Stages 3-5
Route::middleware('role:patient')->prefix('patient')->name('patient.')->group(function () {
    Route::get('/dashboard', [PatientAppointmentController::class, 'dashboard'])->name('dashboard');
    Route::post('/appointments', [PatientAppointmentController::class, 'book'])->name('appointments.book');
    Route::patch('/appointments/{appointment}/cancel', [PatientAppointmentController::class, 'cancel'])->name('appointments.cancel');
    Route::get('/profile', [PatientAppointmentController::class, 'editProfile'])->name('profile.edit');
    Route::patch('/profile', [PatientAppointmentController::class, 'updateProfile'])->name('profile.update');
});