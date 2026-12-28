<?php

use App\Http\Controllers\Maintenance\MaintenanceApplicationController;
use App\Http\Controllers\Maintenance\MaintenanceDashboardController;
use App\Http\Controllers\Maintenance\MaintenanceMemberController;
use App\Http\Controllers\Maintenance\MaintenanceTaskController;
use Illuminate\Support\Facades\Route;

// Maintenance ministry
Route::middleware(['auth', 'roletype:MAINTENANCE', 'weekly'])->prefix('maintenance')->name('maintenance.')->group(function () {
    Route::get('/', MaintenanceDashboardController::class)->name('dashboard');

    Route::resource('tasks', MaintenanceTaskController::class);
    Route::put('tasks/{task}/assignments', [MaintenanceTaskController::class, 'assign'])->name('tasks.assign');

    Route::resource('members', MaintenanceMemberController::class)->only(['index', 'destroy']);

    Route::resource('applications', MaintenanceApplicationController::class)->only(['index', 'show']);
    Route::put('application-settings', [MaintenanceApplicationController::class, 'opening'])->name('applications.opening');
    Route::put('applications/{application}/interview', [MaintenanceApplicationController::class, 'interview'])->name('applications.interview');
    Route::put('applications/{application}/accept', [MaintenanceApplicationController::class, 'accept'])->name('applications.accept');
    Route::put('applications/{application}/decline', [MaintenanceApplicationController::class, 'decline'])->name('applications.decline');
});
