<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\EventDiscoveryController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/organizations', [OrganizationController::class, 'index'])
    ->name('organizations.index');

Route::get('/organizations/create', [OrganizationController::class, 'create'])
    ->name('organizations.create');

Route::post('/organizations', [OrganizationController::class, 'store'])
    ->name('organizations.store');

Route::get('/organizations/{organization}', [OrganizationController::class, 'show'])
    ->name('organizations.show');

Route::get('/organizations/{organization}/edit', [OrganizationController::class, 'edit'])
    ->name('organizations.edit');

Route::put('/organizations/{organization}', [OrganizationController::class, 'update'])
    ->name('organizations.update');

Route::delete('/organizations/{organization}', [OrganizationController::class, 'destroy'])
    ->name('organizations.destroy');

Route::get('/events', [EventController::class, 'index'])
    ->name('events.index');

Route::get('/events/create', [EventController::class, 'create'])
    ->name('events.create');

Route::post('/events', [EventController::class, 'store'])
    ->name('events.store');

Route::get('/events/{event}', [EventController::class, 'show'])
    ->name('events.show');

Route::get('/events/{event}/edit', [EventController::class, 'edit'])
    ->name('events.edit');

Route::put('/events/{event}', [EventController::class, 'update'])
    ->name('events.update');

Route::delete('/events/{event}', [EventController::class, 'destroy'])
    ->name('events.destroy');

Route::get('/tasks', [TaskController::class, 'index'])
    ->name('tasks.index');

Route::get('/tasks/create', [TaskController::class, 'create'])
    ->name('tasks.create');

Route::post('/tasks', [TaskController::class, 'store'])
    ->name('tasks.store');

Route::get('/tasks/{task}', [TaskController::class, 'show'])
    ->name('tasks.show');

Route::get('/tasks/{task}/edit', [TaskController::class, 'edit'])
    ->name('tasks.edit');

Route::put('/tasks/{task}', [TaskController::class, 'update'])
    ->name('tasks.update');

Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])
    ->name('tasks.destroy');

Route::get('/discover', [EventDiscoveryController::class, 'index'])
    ->name('discovery.index');

Route::get('/discover/events/{event}', [EventDiscoveryController::class, 'show'])
    ->name('discovery.show');

Route::post('/discover/events/{event}/register', [EventDiscoveryController::class, 'register'])
    ->name('discovery.register');