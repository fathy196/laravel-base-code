<?php

namespace App\Http\Controllers\Api\V1\User\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\User\Auth\LoginRequest;
use App\Http\Resources\Api\V1\User\Auth\UserAuthResource;
use App\Services\User\Auth\UserAuthService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class LoginController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected UserAuthService $userAuthService
    ) {}

    public function __invoke(LoginRequest $request): JsonResponse
    {
        $result = $this->userAuthService->login($request->validated());

        return $this->success(
            UserAuthResource::make($result),
            __('user_auth.login_success')
        );
    }
}
