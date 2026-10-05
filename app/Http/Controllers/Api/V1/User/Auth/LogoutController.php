<?php

namespace App\Http\Controllers\Api\V1\User\Auth;

use App\Http\Controllers\Controller;
use App\Services\User\Auth\UserAuthService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class LogoutController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected UserAuthService $userAuthService
    ) {}

    public function __invoke(): JsonResponse
    {
        $this->userAuthService->logout();

        return $this->success(
            null,
            __('user_auth.logged_out_successfully')
        );
    }
}
