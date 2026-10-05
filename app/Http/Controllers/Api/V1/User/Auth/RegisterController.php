<?php

namespace App\Http\Controllers\Api\V1\User\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\User\Auth\RegisterRequest;
use App\Http\Resources\Api\V1\User\Profile\UserResource;
use App\Services\User\Auth\UserAuthService;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class RegisterController extends Controller
{
    use ApiResponse;

    public function __construct(
        protected UserAuthService $userAuthService
    ) {}

    public function __invoke(RegisterRequest $request): JsonResponse
    {
        $result = $this->userAuthService->register($request->validated());

        return $this->success(
            UserResource::make($result['user']),
            $result['message'],
            201
        );
    }
}
