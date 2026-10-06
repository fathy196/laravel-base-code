<?php

namespace App\Http\Controllers\Api\V1\Admin\Setting;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Admin\Setting\SettingResource;
use App\Services\Admin\Setting\SettingService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ListSettingsController extends Controller
{
    use ApiResponse;

    public function __construct(protected SettingService $settingService) {}

    public function __invoke(Request $request): JsonResponse
    {
        $perPage = $request->input('per_page', 15);
        $settings = $this->settingService->list($request->all(), $perPage);

        return $this->success(
            SettingResource::collection($settings),
            __('setting.retrieved')
        );
    }
}
