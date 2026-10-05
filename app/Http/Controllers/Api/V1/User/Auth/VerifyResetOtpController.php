<?php

namespace App\Http\Controllers\Api\V1\User\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\User\Auth\VerifyResetOtpRequest;
use App\Services\User\Auth\UserAuthService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class VerifyResetOtpController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected UserAuthService $userAuthService
    ) {}

    public function __invoke(VerifyResetOtpRequest $request): JsonResponse
    {
        $this->userAuthService->verifyResetOtp($request->validated());

        return $this->success(
            null,
            __('user_auth.otp_verified_successfully')
        );
    }
}
