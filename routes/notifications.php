<?php

use App\Http\Controllers\Notifications\AnnouncementController;
use App\Http\Controllers\Notifications\NotificationController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth')->prefix('notifications')->name('notifications.')->group(function () {
    Route::get('/', [NotificationController::class, 'index'])->name('index');
    Route::get('latest', [NotificationController::class, 'latest'])->middleware('throttle:60,1,notifications')->name('latest');
    Route::put('read-all', [NotificationController::class, 'readAll'])->name('read-all');
    Route::delete('read', [NotificationController::class, 'destroyRead'])->name('destroy-read');
    Route::get('{notice}/open', [NotificationController::class, 'open'])->whereUuid('notice')->name('open');
    Route::put('{notice}', [NotificationController::class, 'update'])->whereUuid('notice')->name('update');
    Route::delete('{notice}', [NotificationController::class, 'destroy'])->whereUuid('notice')->name('destroy');
});

Route::middleware(['auth', 'roletype:PASTOR,LEADER', 'can:announcements.send'])->group(function () {
    Route::get('announcements/create', [AnnouncementController::class, 'create'])->name('announcements.create');
    Route::post('announcements', [AnnouncementController::class, 'store'])->middleware('throttle:5,1,announcements')->name('announcements.store');
});
