<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\OrganizationController;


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