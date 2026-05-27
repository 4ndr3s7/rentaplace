<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PropertyController;
use App\Http\Controllers\ContractController;
use App\Http\Controllers\GuestPropertyController;
use App\Http\Controllers\DashboardController;
use Illuminate\Support\Facades\Route;

// Rutas Públicas (sin autenticación)
Route::get('/', function () {
    return view('welcome');
})->name('home');

// Explorar inmuebles como invitado
Route::prefix('explorar')->name('guest.')->group(function () {
    Route::get('/inmuebles', [GuestPropertyController::class, 'index'])->name('properties.index');
    Route::get('/inmuebles/{property}', [GuestPropertyController::class, 'show'])->name('properties.show');
});

// Rutas Autenticadas
use App\Http\Controllers\PanelController;

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::get('/panel', [PanelController::class, 'index'])
    ->middleware(['auth', 'verified'])->name('panel');

Route::middleware('auth')->group(function () {
    // Perfil de usuario
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Gestión de Inmuebles
    Route::get('/properties', [PropertyController::class, 'index'])
        ->middleware('role:admin,owner,tenant')
        ->name('properties.index');

    Route::get('/properties/create', [PropertyController::class, 'create'])
        ->middleware('role:admin,owner')
        ->name('properties.create');

    Route::post('/properties', [PropertyController::class, 'store'])
        ->middleware('role:admin,owner')
        ->name('properties.store');

    Route::get('/properties/{property}/edit', [PropertyController::class, 'edit'])
        ->middleware('role:admin,owner')
        ->name('properties.edit');

    Route::patch('/properties/{property}', [PropertyController::class, 'update'])
        ->middleware('role:admin,owner')
        ->name('properties.update');

    Route::get('/properties/{property}', [PropertyController::class, 'show'])
        ->middleware('role:admin,owner,tenant')
        ->name('properties.show');

    Route::delete('/properties/{property}', [PropertyController::class, 'destroy'])
        ->middleware('role:admin,owner')
        ->name('properties.destroy');

    // Gestión de Contratos
    Route::get('/contracts', [ContractController::class, 'index'])
        ->middleware('role:admin,owner,tenant')
        ->name('contracts.index');

    Route::get('/contracts/create', [ContractController::class, 'create'])
        ->middleware('role:admin,tenant')
        ->name('contracts.create');

    Route::post('/contracts', [ContractController::class, 'store'])
        ->middleware('role:admin,tenant')
        ->name('contracts.store');

    Route::get('/contracts/{contract}', [ContractController::class, 'show'])
        ->middleware('role:admin,owner,tenant')
        ->name('contracts.show');

    Route::patch('/contracts/{contract}/finalize', [ContractController::class, 'finalize'])
        ->middleware('role:admin,owner')
        ->name('contracts.finalize');
});

require __DIR__.'/auth.php';
