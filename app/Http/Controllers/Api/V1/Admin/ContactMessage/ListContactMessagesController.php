<?php

namespace App\Http\Controllers\Api\V1\Admin\ContactMessage;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Admin\ContactMessage\ContactMessageResource;
use App\Services\Admin\ContactMessage\ContactMessageService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ListContactMessagesController extends Controller
{
    use ApiResponse;

    public function __construct(protected ContactMessageService $contactMessageService) {}

    public function __invoke(Request $request): JsonResponse
    {
        $perPage = $request->input('per_page', 15);
        $messages = $this->contactMessageService->list($request->all(), $perPage);

        return $this->success(
            ContactMessageResource::collection($messages),
            __('contact_message.retrieved')
        );
    }
}
