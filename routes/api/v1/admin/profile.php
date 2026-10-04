<?php

use App\Http\Controllers\Api\V1\Admin\Profile\ShowProfileController;
use App\Http\Controllers\Api\V1\Admin\Profile\UpdateProfileController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:admin')->prefix('profile')->group(function () {
    Route::get('/', ShowProfileController::class);
    Route::put('/', UpdateProfileController::class);
});
