<?php

use App\Http\Controllers\Api\V1\Admin\Notification\DeleteAllNotificationsController;
use App\Http\Controllers\Api\V1\Admin\Notification\DeleteNotificationController;
use App\Http\Controllers\Api\V1\Admin\Notification\GetUnreadCountNotificationController;
use App\Http\Controllers\Api\V1\Admin\Notification\ListNotificationsController;
use App\Http\Controllers\Api\V1\Admin\Notification\MarkAllNotificationsAsReadController;
use App\Http\Controllers\Api\V1\Admin\Notification\MarkNotificationAsReadController;
use App\Http\Controllers\Api\V1\Admin\Notification\ToggleNotificationPreferenceController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:admin'])->prefix('notifications')->group(function () {
    Route::get('/', ListNotificationsController::class);
    Route::get('/unread-count', GetUnreadCountNotificationController::class);
    Route::patch('/read-all', MarkAllNotificationsAsReadController::class);
    Route::patch('/{id}/read', MarkNotificationAsReadController::class);
    Route::delete('/{id}', DeleteNotificationController::class);
    Route::delete('/', DeleteAllNotificationsController::class);
    Route::patch('/toggle-preference', ToggleNotificationPreferenceController::class);
});
