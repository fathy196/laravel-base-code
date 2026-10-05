<?php

namespace App\Http\Controllers\Api\V1\User\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\User\Auth\ForgotPasswordRequest;
use App\Services\User\Auth\UserAuthService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class ForgotPasswordController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected UserAuthService $userAuthService
    ) {}

    public function __invoke(ForgotPasswordRequest $request): JsonResponse
    {
        $this->userAuthService->forgotPassword($request->validated());

        return $this->success(
            null,
            __('user_auth.reset_otp_sent')
        );
    }
}
