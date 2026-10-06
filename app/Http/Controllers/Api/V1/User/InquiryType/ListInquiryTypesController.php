<?php

namespace App\Http\Controllers\Api\V1\User\InquiryType;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\User\InquiryType\InquiryTypeResource;
use App\Services\User\InquiryType\InquiryTypeService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class ListInquiryTypesController extends Controller
{
    use ApiResponse;

    public function __construct(protected InquiryTypeService $inquiryTypeService) {}

    public function __invoke(): JsonResponse
    {
        $types = $this->inquiryTypeService->listActive();

        return $this->success(
            InquiryTypeResource::collection($types),
            __('inquiry_type.retrieved')
        );
    }
}
