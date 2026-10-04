<?php

namespace App\Services\Admin\Auth;

use App\Models\Admin;
use Illuminate\Validation\ValidationException;

class AdminAuthService
{
    /**
     * Authenticate admin with email and password.
     *
     * @param  array{email: string, password: string}  $credentials
     * @return array{token: string, admin: Admin, expires_in: int}
     *
     * @throws ValidationException
     */
    public function login(array $credentials): array
    {
        $token = auth('admin')->attempt($credentials);

        if (! $token) {
            throw ValidationException::withMessages([
                'email' => [__('admin_auth.failed')],
            ]);
        }

        /** @var Admin $admin */
        $admin = auth('admin')->user();

        if (! $admin->is_active) {
            auth('admin')->logout();

            throw ValidationException::withMessages([
                'email' => [__('admin_auth.inactive')],
            ]);
        }

        $ttl = (int) (config('jwt.ttl', 525600) * 60);

        return [
            'token' => $token,
            'admin' => $admin,
            'expires_in' => $ttl,
        ];
    }

    /**
     * Log the admin out (Invalidate the token).
     */
    public function logout(): void
    {
        auth('admin')->logout();
    }

    /**
     * Refresh the admin's JWT token.
     *
     * @return array{token: string, admin: Admin, expires_in: int}
     */
    public function refresh(): array
    {
        $token = auth('admin')->refresh();

        /** @var Admin $admin */
        $admin = auth('admin')->user();
        $ttl = (int) (config('jwt.ttl', 525600) * 60);

        return [
            'token' => $token,
            'admin' => $admin,
            'expires_in' => $ttl,
        ];
    }
}
