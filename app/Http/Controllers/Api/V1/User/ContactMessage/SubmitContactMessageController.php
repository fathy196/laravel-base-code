<?php

namespace App\Http\Controllers\Api\V1\User\ContactMessage;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\User\ContactMessage\SubmitContactMessageRequest;
use App\Http\Resources\Api\V1\User\ContactMessage\ContactMessageResource;
use App\Services\User\ContactMessage\ContactMessageService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class SubmitContactMessageController extends Controller
{
    use ApiResponse;

    public function __construct(protected ContactMessageService $contactMessageService) {}

    public function __invoke(SubmitContactMessageRequest $request): JsonResponse
    {
        $user = auth('api')->user();
        $message = $this->contactMessageService->submit($request->validated(), $user);

        return $this->success(
            ContactMessageResource::make($message),
            __('contact_message.submitted'),
            201
        );
    }
}
