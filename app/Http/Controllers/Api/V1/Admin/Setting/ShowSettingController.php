<?php

namespace App\Http\Controllers\Api\V1\Admin\Setting;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Admin\Setting\SettingResource;
use App\Services\Admin\Setting\SettingService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class ShowSettingController extends Controller
{
    use ApiResponse;

    public function __construct(protected SettingService $settingService) {}

    public function __invoke(string $key): JsonResponse
    {
        $setting = $this->settingService->findByKey($key);

        return $this->success(
            SettingResource::make($setting),
            __('setting.retrieved')
        );
    }
}
