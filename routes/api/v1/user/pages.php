<?php

use App\Http\Controllers\Api\V1\User\Page\ListPagesController;
use App\Http\Controllers\Api\V1\User\Page\ShowPageController;
use Illuminate\Support\Facades\Route;

Route::prefix('pages')->group(function () {
    Route::get('/', ListPagesController::class);
    Route::get('/{key}', ShowPageController::class);
});
