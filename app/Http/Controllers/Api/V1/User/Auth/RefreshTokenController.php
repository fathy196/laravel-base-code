<?php

namespace App\Http\Controllers\Api\V1\User\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\User\Auth\UserAuthResource;
use App\Services\User\Auth\UserAuthService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class RefreshTokenController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected UserAuthService $userAuthService
    ) {}

    public function __invoke(): JsonResponse
    {
        $result = $this->userAuthService->refresh();

        return $this->success(
            UserAuthResource::make($result),
            __('user_auth.token_refreshed_successfully')
        );
    }
}
