<?php

use App\Http\Controllers\IT\ActivityLogController;
use App\Http\Controllers\IT\ITDashboardController;
use App\Http\Controllers\IT\LoginActivityController;
use App\Http\Controllers\IT\PrivacyRequestController;
use App\Http\Controllers\IT\SupportTicketController;
use App\Http\Controllers\IT\SystemMonitoringController;
use App\Http\Controllers\IT\TicketAttachmentController;
use App\Http\Controllers\IT\TicketController;
use App\Http\Controllers\IT\TicketMessageController;
use App\Http\Controllers\IT\TicketStatusController;
use App\Http\Controllers\IT\UserMonitoringController;
use App\Models\User;
use Illuminate\Support\Facades\Route;

// The IT team. What each role may do is in config/permissions.php
Route::middleware(['auth', 'roletype:IT'])->prefix('it')->name('it.')->group(function () {
    Route::get('/', ITDashboardController::class)->middleware('can:it.dashboard')->name('dashboard');
    Route::get('users', UserMonitoringController::class)->middleware('can:it.users')->name('users.index');
    Route::get('logins', LoginActivityController::class)->middleware('can:it.logins')->name('logins.index');
    Route::get('activity', ActivityLogController::class)->middleware('can:it.activity')->name('activity.index');
    Route::get('system', SystemMonitoringController::class)->middleware('can:it.system')->name('system.index');
    Route::resource('privacy-requests', PrivacyRequestController::class)->only(['index', 'edit', 'update'])->parameters(['privacy-requests' => 'privacyRequest'])->middleware('can:privacy.manage');

    Route::middleware('can:tickets.manage')->group(function () {
        Route::resource('tickets', TicketController::class)->only(['index', 'show', 'update']);
        Route::put('tickets/{ticket}/accept', [TicketController::class, 'accept'])->name('tickets.accept');
        Route::put('tickets/{ticket}/status', TicketStatusController::class)->name('tickets.status');
        Route::post('tickets/{ticket}/messages', TicketMessageController::class)->middleware('throttle:30,1,ticket-messages')->name('tickets.messages');
        Route::get('attachments/{attachment}', TicketAttachmentController::class)->name('attachments.show');
    });
});

// Leaders and admins report problems to IT
Route::middleware(['auth', 'roletype:' . implode(',', array_diff(User::OFFICE_ROLES, ['IT'])), 'can:tickets.create'])->prefix('support')->name('support.')->group(function () {
    Route::resource('tickets', SupportTicketController::class)->only(['index', 'create', 'show']);
    Route::post('tickets', [SupportTicketController::class, 'store'])->middleware('throttle:10,1,tickets')->name('tickets.store');
    Route::put('tickets/{ticket}/status', TicketStatusController::class)->name('tickets.status');
    Route::post('tickets/{ticket}/messages', TicketMessageController::class)->middleware('throttle:15,1,ticket-messages')->name('tickets.messages');
    Route::get('attachments/{attachment}', TicketAttachmentController::class)->name('attachments.show');
});
