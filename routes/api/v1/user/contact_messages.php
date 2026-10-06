<?php

use App\Http\Controllers\Api\V1\User\ContactMessage\ListUserContactMessagesController;
use App\Http\Controllers\Api\V1\User\ContactMessage\SubmitContactMessageController;
use Illuminate\Support\Facades\Route;

Route::prefix('contact-messages')->group(function () {
    Route::post('/', SubmitContactMessageController::class);

    Route::middleware('auth:api')->group(function () {
        Route::get('/', ListUserContactMessagesController::class);
    });
});
