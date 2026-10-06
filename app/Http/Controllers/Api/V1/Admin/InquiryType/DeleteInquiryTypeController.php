<?php

namespace App\Http\Controllers\Api\V1\Admin\InquiryType;

use App\Http\Controllers\Controller;
use App\Services\Admin\InquiryType\InquiryTypeService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class DeleteInquiryTypeController extends Controller
{
    use ApiResponse;

    public function __construct(protected InquiryTypeService $inquiryTypeService) {}

    public function __invoke(int $id): JsonResponse
    {
        $this->inquiryTypeService->delete($id);

        return $this->success(
            null,
            __('inquiry_type.deleted')
        );
    }
}
