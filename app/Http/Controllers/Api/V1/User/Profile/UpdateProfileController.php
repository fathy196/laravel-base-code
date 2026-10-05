<?php

namespace App\Http\Controllers\Api\V1\User\Profile;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\User\Profile\UpdateProfileRequest;
use App\Http\Resources\Api\V1\User\Profile\UserResource;
use App\Services\User\Profile\UserProfileService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class UpdateProfileController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected UserProfileService $userProfileService
    ) {}

    public function __invoke(UpdateProfileRequest $request): JsonResponse
    {
        $user = $this->userProfileService->updateProfile($request->user(), $request->validated());

        return $this->success(
            UserResource::make($user),
            __('user_auth.profile_updated')
        );
    }
}
