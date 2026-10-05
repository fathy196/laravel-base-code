<?php

use App\Http\Controllers\Api\V1\User\Auth\ForgotPasswordController;
use App\Http\Controllers\Api\V1\User\Auth\LoginController;
use App\Http\Controllers\Api\V1\User\Auth\LogoutController;
use App\Http\Controllers\Api\V1\User\Auth\RefreshTokenController;
use App\Http\Controllers\Api\V1\User\Auth\RegisterController;
use App\Http\Controllers\Api\V1\User\Auth\ResendOtpController;
use App\Http\Controllers\Api\V1\User\Auth\ResetPasswordController;
use App\Http\Controllers\Api\V1\User\Auth\VerifyOtpController;
use App\Http\Controllers\Api\V1\User\Auth\VerifyResetOtpController;
use Illuminate\Support\Facades\Route;

Route::prefix('auth')->group(function () {
    // Public routes
    Route::post('/register', RegisterController::class);
    Route::post('/verify-otp', VerifyOtpController::class);
    Route::post('/resend-otp', ResendOtpController::class);
    Route::post('/login', LoginController::class);
    Route::post('/forgot-password', ForgotPasswordController::class);
    Route::post('/verify-reset-otp', VerifyResetOtpController::class);
    Route::post('/reset-password', ResetPasswordController::class);

    // Protected routes
    Route::middleware(['auth:api'])->group(function () {
        Route::post('/logout', LogoutController::class);
        Route::post('/refresh', RefreshTokenController::class);
    });
});
