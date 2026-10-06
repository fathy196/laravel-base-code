<?php

namespace App\Http\Controllers\Api\V1\Admin\ContactMessage;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Admin\ContactMessage\ContactMessageResource;
use App\Services\Admin\ContactMessage\ContactMessageService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class ShowContactMessageController extends Controller
{
    use ApiResponse;

    public function __construct(protected ContactMessageService $contactMessageService) {}

    public function __invoke(int $id): JsonResponse
    {
        $message = $this->contactMessageService->findById($id);

        return $this->success(
            ContactMessageResource::make($message),
            __('contact_message.retrieved')
        );
    }
}
