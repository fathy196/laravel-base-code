<?php

namespace App\Http\Controllers\Api\V1\Admin\ContactMessage;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\ContactMessage\UpdateContactMessageStatusRequest;
use App\Http\Resources\Api\V1\Admin\ContactMessage\ContactMessageResource;
use App\Services\Admin\ContactMessage\ContactMessageService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class UpdateContactMessageStatusController extends Controller
{
    use ApiResponse;

    public function __construct(protected ContactMessageService $contactMessageService) {}

    public function __invoke(UpdateContactMessageStatusRequest $request, int $id): JsonResponse
    {
        $validated = $request->validated();
        $message = $this->contactMessageService->updateStatus(
            $id,
            $validated['status'],
            $validated['admin_notes'] ?? null
        );

        return $this->success(
            ContactMessageResource::make($message),
            __('contact_message.status_updated')
        );
    }
}
