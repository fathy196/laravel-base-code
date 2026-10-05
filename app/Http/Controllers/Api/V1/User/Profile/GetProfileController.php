<?php

namespace App\Http\Controllers\Api\V1\User\Profile;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\User\Profile\UserResource;
use App\Services\User\Profile\UserProfileService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class GetProfileController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected UserProfileService $userProfileService
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $user = $this->userProfileService->getProfile($request->user());

        return $this->success(
            UserResource::make($user),
            __('user_auth.profile_retrieved')
        );
    }
}
