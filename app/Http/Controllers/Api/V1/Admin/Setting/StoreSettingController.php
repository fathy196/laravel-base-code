<?php

namespace App\Http\Controllers\Api\V1\Admin\Setting;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\Setting\StoreSettingRequest;
use App\Http\Resources\Api\V1\Admin\Setting\SettingResource;
use App\Services\Admin\Setting\SettingService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class StoreSettingController extends Controller
{
    use ApiResponse;

    public function __construct(protected SettingService $settingService) {}

    public function __invoke(StoreSettingRequest $request): JsonResponse
    {
        $setting = $this->settingService->store($request->validated());

        return $this->success(
            SettingResource::make($setting),
            __('setting.created'),
            201
        );
    }
}
