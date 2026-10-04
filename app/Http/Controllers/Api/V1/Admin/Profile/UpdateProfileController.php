<?php

namespace App\Http\Controllers\Api\V1\Admin\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\Profile\UpdateProfileRequest;
use App\Http\Resources\Api\V1\Admin\Profile\AdminResource;
use App\Services\Admin\Profile\AdminProfileService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class UpdateProfileController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected AdminProfileService $adminProfileService
    ) {}

    public function __invoke(UpdateProfileRequest $request): JsonResponse
    {
        $admin = $this->adminProfileService->getProfile();
        $updatedAdmin = $this->adminProfileService->updateProfile($admin, $request->validated());

        return $this->success(
            AdminResource::make($updatedAdmin),
            __('admin_profile.updated')
        );
    }
}
