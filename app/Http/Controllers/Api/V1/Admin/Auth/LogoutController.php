<?php

namespace App\Http\Controllers\Api\V1\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Services\Admin\Auth\AdminAuthService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class LogoutController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected AdminAuthService $adminAuthService
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $this->adminAuthService->logout();

        return $this->success(
            null,
            __('admin_auth.logout_success')
        );
    }
}
