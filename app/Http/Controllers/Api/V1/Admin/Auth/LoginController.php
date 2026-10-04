<?php

namespace App\Http\Controllers\Api\V1\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Admin\Auth\LoginRequest;
use App\Http\Resources\Api\V1\Admin\Auth\AdminAuthResource;
use App\Services\Admin\Auth\AdminAuthService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class LoginController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected AdminAuthService $adminAuthService
    ) {}

    public function __invoke(LoginRequest $request): JsonResponse
    {
        $result = $this->adminAuthService->login($request->validated());

        return $this->success(
            AdminAuthResource::make($result),
            __('admin_auth.login_success')
        );
    }
}
