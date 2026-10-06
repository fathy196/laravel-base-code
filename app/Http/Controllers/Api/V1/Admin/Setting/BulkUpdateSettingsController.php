<?php

namespace App\Http\Controllers\Api\V1\Admin\Setting;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\Setting\BulkUpdateSettingsRequest;
use App\Services\Admin\Setting\SettingService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class BulkUpdateSettingsController extends Controller
{
    use ApiResponse;

    public function __construct(protected SettingService $settingService) {}

    public function __invoke(BulkUpdateSettingsRequest $request): JsonResponse
    {
        $updatedCount = $this->settingService->bulkUpdate($request->validated()['settings']);

        return $this->success(
            ['updated_count' => $updatedCount],
            __('setting.bulk_updated')
        );
    }
}
