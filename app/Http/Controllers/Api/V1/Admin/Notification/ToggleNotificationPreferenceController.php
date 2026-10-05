<?php

namespace App\Http\Controllers\Api\V1\Admin\Notification;

use App\Http\Controllers\Controller;
use App\Services\Admin\Notification\NotificationService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ToggleNotificationPreferenceController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected NotificationService $notificationService
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $status = $this->notificationService->togglePreference($request->user());

        return $this->success(
            ['receives_notifications' => $status],
            $status ? __('notification.preference_enabled') : __('notification.preference_disabled')
        );
    }
}
