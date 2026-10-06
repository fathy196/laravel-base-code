<?php

namespace App\Http\Controllers\Api\V1\Admin\InquiryType;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Admin\InquiryType\InquiryTypeResource;
use App\Services\Admin\InquiryType\InquiryTypeService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ListInquiryTypesController extends Controller
{
    use ApiResponse;

    public function __construct(protected InquiryTypeService $inquiryTypeService) {}

    public function __invoke(Request $request): JsonResponse
    {
        $perPage = $request->input('per_page', 15);
        $types = $this->inquiryTypeService->list($request->all(), $perPage);

        return $this->success(
            InquiryTypeResource::collection($types),
            __('inquiry_type.retrieved')
        );
    }
}
