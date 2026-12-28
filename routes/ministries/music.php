<?php

use App\Http\Controllers\Music\MusicApplicationController;
use App\Http\Controllers\Music\MusicAssignmentController;
use App\Http\Controllers\Music\MusicDashboardController;
use App\Http\Controllers\Music\MusicEventController;
use App\Http\Controllers\Music\MusicLineupController;
use App\Http\Controllers\Music\MusicMemberController;
use App\Http\Controllers\Music\MusicPracticeController;
use Illuminate\Support\Facades\Route;

// Music ministry
Route::middleware(['auth', 'roletype:MUSIC', 'weekly'])->prefix('music')->name('music.')->group(function () {
    Route::get('/', MusicDashboardController::class)->name('dashboard');

    Route::get('availability', [MusicEventController::class, 'availability'])->name('availability');
    Route::resource('events', MusicEventController::class);
    Route::put('events/{event}/lineup', [MusicLineupController::class, 'update'])->name('lineups.update');
    Route::post('events/{event}/assignments', [MusicAssignmentController::class, 'store'])->name('assignments.store');
    Route::delete('assignments/{assignment}', [MusicAssignmentController::class, 'destroy'])->name('assignments.destroy');

    Route::resource('practices', MusicPracticeController::class);
    Route::put('practices/{practice}/attendance', [MusicPracticeController::class, 'attendance'])->name('practices.attendance');

    Route::resource('members', MusicMemberController::class)->only(['index', 'destroy']);

    Route::resource('applications', MusicApplicationController::class)->only(['index', 'show']);
    Route::put('application-settings', [MusicApplicationController::class, 'opening'])->name('applications.opening');
    Route::put('applications/{application}/interview', [MusicApplicationController::class, 'interview'])->name('applications.interview');
    Route::put('applications/{application}/accept', [MusicApplicationController::class, 'accept'])->name('applications.accept');
    Route::put('applications/{application}/decline', [MusicApplicationController::class, 'decline'])->name('applications.decline');
});
