<?php

namespace App\Http\Controllers\Api\V1\User\ContactMessage;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\User\ContactMessage\ContactMessageResource;
use App\Services\User\ContactMessage\ContactMessageService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ListUserContactMessagesController extends Controller
{
    use ApiResponse;

    public function __construct(protected ContactMessageService $contactMessageService) {}

    public function __invoke(Request $request): JsonResponse
    {
        $userId = auth('api')->id();
        $perPage = $request->input('per_page', 15);
        $messages = $this->contactMessageService->listForUser($userId, $perPage);

        return $this->success(
            ContactMessageResource::collection($messages),
            __('contact_message.retrieved')
        );
    }
}
