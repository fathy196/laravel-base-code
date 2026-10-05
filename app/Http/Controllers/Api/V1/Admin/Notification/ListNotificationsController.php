<?php

namespace App\Http\Controllers\Api\V1\Admin\Notification;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\Notification\ListNotificationsRequest;
use App\Http\Resources\Api\V1\Admin\Notification\NotificationResource;
use App\Services\Admin\Notification\NotificationService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class ListNotificationsController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function __invoke(ListNotificationsRequest $request): JsonResponse
    {
        $perPage = $request->input('per_page', 15);
        $notifications = $this->notificationService->list($request->user(), $perPage);

        return $this->success(
            NotificationResource::collection($notifications),
            __('notification.list_retrieved')
        );
    }
}
