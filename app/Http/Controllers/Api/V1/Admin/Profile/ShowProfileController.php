<?php

namespace App\Http\Controllers\Api\V1\Admin\Profile;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Admin\Profile\AdminResource;
use App\Services\Admin\Profile\AdminProfileService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class ShowProfileController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected AdminProfileService $adminProfileService
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $admin = $this->adminProfileService->getProfile();

        return $this->success(
            AdminResource::make($admin),
            __('admin_profile.retrieved')
        );
    }
}
