<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Página principal: redirige al login
Route::redirect('/', '/login')->name('inicio');

// Rutas para usuarios que no han iniciado sesión
Route::middleware('guest')->group(function () {

    // Mostrar formulario de login
    Route::get('/login', [AuthController::class, 'create'])
        ->name('login');

    // Procesar inicio de sesión
    Route::post('/login', [AuthController::class, 'store'])
        ->middleware('throttle:3,1')
        ->name('login.store');

});

// Rutas protegidas para usuarios autenticados
Route::middleware(['auth', 'active'])->group(function () {

    // Panel administrativo
    Route::get('/panel', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Cerrar sesión
    Route::post('/logout', [AuthController::class, 'destroy'])
        ->name('logout');

});