<?php

use App\Http\Controllers\Dance\DanceApplicationController;
use App\Http\Controllers\Dance\DanceAssignmentController;
use App\Http\Controllers\Dance\DanceDashboardController;
use App\Http\Controllers\Dance\DanceMemberController;
use App\Http\Controllers\Dance\DancePracticeController;
use Illuminate\Support\Facades\Route;

// Dance ministry
Route::middleware(['auth', 'roletype:DANCE', 'weekly'])->prefix('dance')->name('dance.')->group(function () {
    Route::get('/', DanceDashboardController::class)->name('dashboard');

    // The events and songs come from the music ministry
    Route::get('events', [DanceAssignmentController::class, 'index'])->name('assignments.index');
    Route::get('events/{event}', [DanceAssignmentController::class, 'show'])->name('assignments.show');
    Route::post('events/{event}/assignments', [DanceAssignmentController::class, 'store'])->name('assignments.store');
    Route::resource('assignments', DanceAssignmentController::class)->only(['edit', 'update', 'destroy']);

    Route::resource('practices', DancePracticeController::class);
    Route::put('practices/{practice}/attendance', [DancePracticeController::class, 'attendance'])->name('practices.attendance');

    Route::resource('members', DanceMemberController::class)->only(['index', 'destroy']);

    Route::resource('applications', DanceApplicationController::class)->only(['index', 'show']);
    Route::put('application-settings', [DanceApplicationController::class, 'opening'])->name('applications.opening');
    Route::put('applications/{application}/interview', [DanceApplicationController::class, 'interview'])->name('applications.interview');
    Route::put('applications/{application}/accept', [DanceApplicationController::class, 'accept'])->name('applications.accept');
    Route::put('applications/{application}/decline', [DanceApplicationController::class, 'decline'])->name('applications.decline');
});
