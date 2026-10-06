<?php

use App\Http\Controllers\Api\V1\Admin\Page\DeletePageController;
use App\Http\Controllers\Api\V1\Admin\Page\ListPagesController;
use App\Http\Controllers\Api\V1\Admin\Page\ShowPageController;
use App\Http\Controllers\Api\V1\Admin\Page\StorePageController;
use App\Http\Controllers\Api\V1\Admin\Page\TogglePageStatusController;
use App\Http\Controllers\Api\V1\Admin\Page\UpdatePageController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:admin')->prefix('pages')->group(function () {
    Route::get('/', ListPagesController::class);
    Route::post('/', StorePageController::class);
    Route::get('/{id_or_key}', ShowPageController::class);
    Route::post('/{id}', UpdatePageController::class);
    Route::patch('/{id}/toggle', TogglePageStatusController::class);
    Route::delete('/{id}', DeletePageController::class);
});
