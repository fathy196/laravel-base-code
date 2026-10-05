<?php

namespace App\Http\Controllers\Api\V1\User\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\User\Auth\ResendOtpRequest;
use App\Services\User\Auth\UserAuthService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class ResendOtpController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected UserAuthService $userAuthService
    ) {}

    public function __invoke(ResendOtpRequest $request): JsonResponse
    {
        $this->userAuthService->resendOtp($request->validated());

        return $this->success(
            null,
            __('user_auth.otp_resent_successfully')
        );
    }
}
