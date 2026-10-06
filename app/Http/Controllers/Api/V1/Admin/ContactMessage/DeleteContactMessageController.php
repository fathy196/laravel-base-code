<?php

namespace App\Http\Controllers\Api\V1\Admin\ContactMessage;

use App\Http\Controllers\Controller;
use App\Services\Admin\ContactMessage\ContactMessageService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class DeleteContactMessageController extends Controller
{
    use ApiResponse;

    public function __construct(protected ContactMessageService $contactMessageService) {}

    public function __invoke(int $id): JsonResponse
    {
        $this->contactMessageService->delete($id);

        return $this->success(
            null,
            __('contact_message.deleted')
        );
    }
}
