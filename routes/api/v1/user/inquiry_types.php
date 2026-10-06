<?php

use App\Http\Controllers\Api\V1\User\InquiryType\ListInquiryTypesController;
use Illuminate\Support\Facades\Route;

Route::prefix('inquiry-types')->group(function () {
    Route::get('/', ListInquiryTypesController::class);
});
