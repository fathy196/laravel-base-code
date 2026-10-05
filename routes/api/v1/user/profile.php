<?php

use App\Http\Controllers\Api\V1\User\Profile\GetProfileController;
use App\Http\Controllers\Api\V1\User\Profile\UpdateProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:api'])->prefix('profile')->group(function () {
    Route::get('/', GetProfileController::class);
    Route::put('/', UpdateProfileController::class);
});
