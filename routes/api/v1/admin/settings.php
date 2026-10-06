<?php

use App\Http\Controllers\Api\V1\Admin\Setting\BulkUpdateSettingsController;
use App\Http\Controllers\Api\V1\Admin\Setting\DeleteSettingController;
use App\Http\Controllers\Api\V1\Admin\Setting\ListSettingsController;
use App\Http\Controllers\Api\V1\Admin\Setting\ShowSettingController;
use App\Http\Controllers\Api\V1\Admin\Setting\StoreSettingController;
use App\Http\Controllers\Api\V1\Admin\Setting\UpdateSettingController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:admin')->prefix('settings')->group(function () {
    Route::get('/', ListSettingsController::class);
    Route::post('/', StoreSettingController::class);
    Route::post('/bulk', BulkUpdateSettingsController::class);
    Route::get('/{key}', ShowSettingController::class);
    Route::put('/{key}', UpdateSettingController::class);
    Route::delete('/{key}', DeleteSettingController::class);
});
