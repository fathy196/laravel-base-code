<?php

namespace App\Http\Controllers\Api\V1\Admin\InquiryType;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\InquiryType\UpdateInquiryTypeRequest;
use App\Http\Resources\Api\V1\Admin\InquiryType\InquiryTypeResource;
use App\Services\Admin\InquiryType\InquiryTypeService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class UpdateInquiryTypeController extends Controller
{
    use ApiResponse;

    public function __construct(protected InquiryTypeService $inquiryTypeService) {}

    public function __invoke(UpdateInquiryTypeRequest $request, int $id): JsonResponse
    {
        $type = $this->inquiryTypeService->update($id, $request->validated());

        return $this->success(
            InquiryTypeResource::make($type),
            __('inquiry_type.updated')
        );
    }
}
