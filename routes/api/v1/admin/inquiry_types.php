<?php

use App\Http\Controllers\Api\V1\Admin\InquiryType\DeleteInquiryTypeController;
use App\Http\Controllers\Api\V1\Admin\InquiryType\ListInquiryTypesController;
use App\Http\Controllers\Api\V1\Admin\InquiryType\ShowInquiryTypeController;
use App\Http\Controllers\Api\V1\Admin\InquiryType\StoreInquiryTypeController;
use App\Http\Controllers\Api\V1\Admin\InquiryType\ToggleInquiryTypeStatusController;
use App\Http\Controllers\Api\V1\Admin\InquiryType\UpdateInquiryTypeController;
use Illuminate\Support\Facades\Route;

Route::middleware('auth:admin')->prefix('inquiry-types')->group(function () {
    Route::get('/', ListInquiryTypesController::class);
    Route::post('/', StoreInquiryTypeController::class);
    Route::get('/{id}', ShowInquiryTypeController::class);
    Route::put('/{id}', UpdateInquiryTypeController::class);
    Route::patch('/{id}/toggle', ToggleInquiryTypeStatusController::class);
    Route::delete('/{id}', DeleteInquiryTypeController::class);
});
