<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\TicketController;
use App\Http\Controllers\Admin\RoleController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\PatientController;
use App\Http\Controllers\Admin\DoctorController;

// Redirigir la raíz al panel de administración
Route::redirect('/', '/admin');

// Grupo de rutas protegidas por autenticación (Jetstream + Sanctum)
Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->prefix('admin')->name('admin.')->group(function () {

    // --- Dashboard ---
    // Página de inicio del panel administrativo
    Route::get('/dashboard', function () {
        return view('admin.dashboard'); // vista en resources/views/admin/dashboard.blade.php
    })->name('dashboard');

    // --- Roles y Permisos ---
    // CRUD para gestionar roles del sistema
    Route::resource('roles', RoleController::class);

    // --- Usuarios ---
    // CRUD para gestionar los usuarios registrados
    Route::resource('users', UserController::class);

    // --- Pacientes ---
    // Gestión de expedientes médicos de pacientes (sin create/store, se crean desde Usuarios)
    Route::resource('patients', PatientController::class)->except(['create', 'store', 'destroy']);

    // --- Doctores ---
    // CRUD para gestionar los doctores del sistema
    Route::resource('doctors', DoctorController::class);

    // --- Soporte (Tickets) ---
    // Listado de todos los tickets de soporte
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');

    // Formulario para crear un nuevo ticket
    Route::get('/tickets/create', [TicketController::class, 'create'])->name('tickets.create');

    // Guardar el nuevo ticket en la base de datos
    Route::post('/tickets', [TicketController::class, 'store'])->name('tickets.store');

    // Ver el detalle de un ticket específico
    Route::get('/tickets/{ticket}', [TicketController::class, 'show'])->name('tickets.show');

    // Actualizar el estado de un ticket (abierto, en progreso, cerrado)
    Route::patch('/tickets/{ticket}/status', [TicketController::class, 'updateStatus'])->name('tickets.updateStatus');

    // Eliminar un ticket de soporte
    Route::delete('/tickets/{ticket}', [TicketController::class, 'destroy'])->name('tickets.destroy');
});
