<?php

namespace App\Http\Controllers\Api\V1\Admin\Notification;

use App\Http\Controllers\Controller;
use App\Services\Admin\Notification\NotificationService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GetUnreadCountNotificationController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $unreadCount = $this->notificationService->unreadCount($request->user());

        return $this->success(
            ['unread_count' => $unreadCount],
            __('notification.unread_count_retrieved')
        );
    }
}
