<?php

use App\Http\Controllers\Api\V1\Admin\ContactMessage\DeleteContactMessageController;
use App\Http\Controllers\Api\V1\Admin\ContactMessage\ListContactMessagesController;
use App\Http\Controllers\Api\V1\Admin\ContactMessage\ShowContactMessageController;
use App\Http\Controllers\Api\V1\Admin\ContactMessage\UpdateContactMessageStatusController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:admin')->prefix('contact-messages')->group(function () {
    Route::get('/', ListContactMessagesController::class);
    Route::get('/{id}', ShowContactMessageController::class);
    Route::patch('/{id}/status', UpdateContactMessageStatusController::class);
    Route::delete('/{id}', DeleteContactMessageController::class);
});
