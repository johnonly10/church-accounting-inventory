<?php

use App\Http\Controllers\Media\MediaApplicationController;
use App\Http\Controllers\Media\MediaAssignmentController;
use App\Http\Controllers\Media\MediaDashboardController;
use App\Http\Controllers\Media\MediaMemberController;
use App\Http\Controllers\Media\MediaTaskController;
use Illuminate\Support\Facades\Route;

// Media ministry
Route::middleware(['auth', 'roletype:MEDIA', 'weekly'])->prefix('media')->name('media.')->group(function () {
    Route::get('/', MediaDashboardController::class)->name('dashboard');

    Route::resource('assignments', MediaAssignmentController::class)->except('show');
    Route::resource('tasks', MediaTaskController::class)->except('show');

    Route::resource('members', MediaMemberController::class)->only(['index', 'destroy']);

    Route::resource('applications', MediaApplicationController::class)->only(['index', 'show']);
    Route::put('application-settings', [MediaApplicationController::class, 'opening'])->name('applications.opening');
    Route::put('applications/{application}/interview', [MediaApplicationController::class, 'interview'])->name('applications.interview');
    Route::put('applications/{application}/accept', [MediaApplicationController::class, 'accept'])->name('applications.accept');
    Route::put('applications/{application}/decline', [MediaApplicationController::class, 'decline'])->name('applications.decline');
});
