<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AppointmentController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ScheduleController;
use App\Http\Controllers\Admin\ServiceController;

// Public Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/servicos', [HomeController::class, 'services'])->name('services');
Route::get('/galeria', [HomeController::class, 'gallery'])->name('gallery');
Route::get('/sobre', [HomeController::class, 'about'])->name('about');

// Appointments
Route::get('/agendar', [AppointmentController::class, 'create'])->name('appointments.create');
Route::post('/agendar', [AppointmentController::class, 'store'])->name('appointments.store');
Route::get('/api/slots', [AppointmentController::class, 'getAvailableSlots'])->name('appointments.slots');

// Auth Routes
Route::post('/login', [AuthController::class, 'login'])->name('login');
Route::get('/login', [AuthController::class, 'showLogin'])->name('login.show');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Admin Routes
Route::middleware(['auth', 'barber'])->prefix('admin')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');
    Route::get('/dashboard-data', [DashboardController::class, 'getDashboardData'])->name('admin.dashboard-data');
    Route::get('/agendamentos', [ScheduleController::class, 'index'])->name('admin.appointments');
    Route::post('/agendamentos/{appointment}/confirm', [ScheduleController::class, 'confirm'])->name('admin.appointments.confirm');
    Route::patch('/agendamentos/{appointment}/status', [ScheduleController::class, 'updateStatus'])->name('admin.appointments.update-status');
});

// Admin Services - APENAS ADMIN
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {
    Route::get('/servicos', [ServiceController::class, 'index'])->name('admin.services');
    Route::get('/servicos/novo', [ServiceController::class, 'create'])->name('admin.services.create');
    Route::post('/servicos', [ServiceController::class, 'store'])->name('admin.services.store');
    Route::get('/servicos/{service}/editar', [ServiceController::class, 'edit'])->name('admin.services.edit');
    Route::put('/servicos/{service}', [ServiceController::class, 'update'])->name('admin.services.update');
    Route::delete('/servicos/{service}', [ServiceController::class, 'destroy'])->name('admin.services.destroy');
});