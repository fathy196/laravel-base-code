<?php

namespace App\Http\Controllers\Api\V1\Admin\Auth;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\Admin\Auth\AdminAuthResource;
use App\Services\Admin\Auth\AdminAuthService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class RefreshTokenController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected AdminAuthService $adminAuthService
    ) {}

    public function __invoke(Request $request): JsonResponse
    {
        $result = $this->adminAuthService->refresh();

        return $this->success(
            AdminAuthResource::make($result),
            __('admin_auth.refresh_success')
        );
    }
}
