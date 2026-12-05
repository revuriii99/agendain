<?php

use App\Http\Controllers\MembershipController;
use App\Http\Controllers\OrganizationController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->group(function () {
    Route::resource('organizations', OrganizationController::class);

    Route::post('/organizations/{organization}/join', [MembershipController::class, 'join'])
        ->name('organizations.join');
    Route::patch('/memberships/{member}/approve', [MembershipController::class, 'approve'])
        ->name('memberships.approve');
    Route::patch('/memberships/{member}/reject', [MembershipController::class, 'reject'])
        ->name('memberships.reject');
    Route::patch('/memberships/{member}/role', [MembershipController::class, 'updateRole'])
        ->name('memberships.role');
});
