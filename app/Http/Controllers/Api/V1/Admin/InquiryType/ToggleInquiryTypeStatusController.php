<?php

namespace App\Http\Controllers\Api\V1\Admin\InquiryType;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Admin\InquiryType\InquiryTypeResource;
use App\Services\Admin\InquiryType\InquiryTypeService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class ToggleInquiryTypeStatusController extends Controller
{
    use ApiResponse;

    public function __construct(protected InquiryTypeService $inquiryTypeService) {}

    public function __invoke(int $id): JsonResponse
    {
        $type = $this->inquiryTypeService->toggleStatus($id);

        return $this->success(
            InquiryTypeResource::make($type),
            __('inquiry_type.status_toggled')
        );
    }
}
