<?php

namespace App\Http\Controllers\Api\V1\Admin\InquiryType;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\InquiryType\StoreInquiryTypeRequest;
use App\Http\Resources\Api\V1\Admin\InquiryType\InquiryTypeResource;
use App\Services\Admin\InquiryType\InquiryTypeService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class StoreInquiryTypeController extends Controller
{
    use ApiResponse;

    public function __construct(protected InquiryTypeService $inquiryTypeService) {}

    public function __invoke(StoreInquiryTypeRequest $request): JsonResponse
    {
        $type = $this->inquiryTypeService->store($request->validated());

        return $this->success(
            InquiryTypeResource::make($type),
            __('inquiry_type.created'),
            201
        );
    }
}
