<?php

namespace App\Http\Controllers\Api\V1\User\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\User\Auth\VerifyOtpRequest;
use App\Http\Resources\Api\V1\User\Auth\UserAuthResource;
use App\Services\User\Auth\UserAuthService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class VerifyOtpController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected UserAuthService $userAuthService
    ) {}

    public function __invoke(VerifyOtpRequest $request): JsonResponse
    {
        $result = $this->userAuthService->verifyOtp($request->validated());

        return $this->success(
            UserAuthResource::make($result),
            __('user_auth.otp_verified_successfully')
        );
    }
}
