<?php

use App\Http\Controllers\Posterity\PosterityApplicationController;
use App\Http\Controllers\Posterity\PosterityAttendanceController;
use App\Http\Controllers\Posterity\PosterityConsentController;
use App\Http\Controllers\Posterity\PosterityDashboardController;
use App\Http\Controllers\Posterity\PosterityEventController;
use App\Http\Controllers\Posterity\PosterityMemberController;
use App\Http\Controllers\Posterity\PosterityNotificationController;
use App\Http\Controllers\Posterity\PosterityParticipantController;
use App\Http\Controllers\Posterity\PosterityRegistrationController;
use Illuminate\Support\Facades\Route;

// Posterity ministry
Route::middleware(['auth', 'roletype:POSTERITY', 'weekly'])->prefix('posterity')->name('posterity.')->group(function () {
    Route::get('/', PosterityDashboardController::class)->name('dashboard');

    Route::resource('events', PosterityEventController::class);
    Route::get('attendance', [PosterityAttendanceController::class, 'index'])->name('attendance.index');
    Route::get('events/{event}/attendance', [PosterityAttendanceController::class, 'show'])->name('attendance.show');
    Route::post('events/{event}/attendance', [PosterityAttendanceController::class, 'store'])->name('attendance.store');
    Route::put('attendance/{attendance}', [PosterityAttendanceController::class, 'update'])->name('attendance.update');

    Route::get('registrations', [PosterityRegistrationController::class, 'index'])->name('registrations.index');
    Route::resource('participants', PosterityParticipantController::class)->only(['index', 'show']);
    Route::get('consents/{consent}', [PosterityConsentController::class, 'show'])->name('consents.show');

    Route::get('notifications', [PosterityNotificationController::class, 'index'])->name('notifications.index');
    Route::post('notifications/{notification}/resend', [PosterityNotificationController::class, 'resend'])->name('notifications.resend');

    Route::resource('members', PosterityMemberController::class)->only(['index', 'destroy']);

    // Members who want to help with the children
    Route::resource('applications', PosterityApplicationController::class)->only(['index', 'show']);
    Route::put('application-settings', [PosterityApplicationController::class, 'opening'])->name('applications.opening');
    Route::put('applications/{application}/interview', [PosterityApplicationController::class, 'interview'])->name('applications.interview');
    Route::put('applications/{application}/accept', [PosterityApplicationController::class, 'accept'])->name('applications.accept');
    Route::put('applications/{application}/decline', [PosterityApplicationController::class, 'decline'])->name('applications.decline');
});

// Parents and guardians, from their member account
Route::middleware(['auth', 'roletype:MEMBER', 'weekly'])->prefix('member/posterity')->name('member.posterity.')->group(function () {
    Route::get('/', [PosterityRegistrationController::class, 'family'])->name('index');
    Route::get('events/{event}/register', [PosterityRegistrationController::class, 'create'])->name('register');
    Route::post('events/{event}/register', [PosterityRegistrationController::class, 'store'])->middleware(['verified.email', 'throttle:20,1,children'])->name('store');
    Route::delete('registrations/{registration}', [PosterityRegistrationController::class, 'destroy'])->name('destroy');

    Route::get('registrations/{registration}/consent', [PosterityConsentController::class, 'create'])->name('consent.create');
    Route::post('registrations/{registration}/consent', [PosterityConsentController::class, 'store'])->name('consent.store');

    Route::get('children/{participant}/edit', [PosterityParticipantController::class, 'edit'])->name('children.edit');
    Route::put('children/{participant}', [PosterityParticipantController::class, 'update'])->name('children.update');
});
