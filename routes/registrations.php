<?php

use App\Http\Controllers\EventDiscoveryController;
use App\Http\Controllers\RegistrationController;
use Illuminate\Support\Facades\Route;

// Halaman publik: dapat diakses tanpa login.
Route::get('/discover', [EventDiscoveryController::class, 'index'])->name('discovery.index');
Route::get('/discover/events/{event}', [EventDiscoveryController::class, 'show'])->name('discovery.show');

Route::middleware('auth')->group(function () {
    Route::post('/discover/events/{event}/register', [RegistrationController::class, 'store'])
        ->name('registrations.store');
    Route::patch('/discover/events/{event}/cancel', [RegistrationController::class, 'cancel'])
        ->name('registrations.cancel');
    Route::get('/my-registrations', [RegistrationController::class, 'mine'])
        ->name('registrations.mine');

    Route::get('/events/{event}/participants', [RegistrationController::class, 'participants'])
        ->name('events.participants');
    Route::patch('/registrations/{registration}/check-in', [RegistrationController::class, 'checkIn'])
        ->name('registrations.checkin');
});
