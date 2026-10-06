<?php

use App\Http\Controllers\Api\V1\User\Setting\ListSettingsController;
use App\Http\Controllers\Api\V1\User\Setting\ShowSettingController;
use Illuminate\Support\Facades\Route;

Route::prefix('settings')->group(function () {
    Route::get('/', ListSettingsController::class);
    Route::get('/{key}', ShowSettingController::class);
});
