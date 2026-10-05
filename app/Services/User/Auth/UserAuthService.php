<?php

namespace App\Services\User\Auth;

use App\Models\User;
use App\Services\Common\OtpService;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class UserAuthService
{
    public function __construct(
        protected OtpService $otpService
    ) {}

    /**
     * Register a new user and generate a 4-digit OTP.
     */
    public function register(array $data): array
    {
        $user = User::create([
            'national_id' => $data['national_id'],
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'password' => $data['password'],
        ]);

        $this->otpService->generate($user->phone, 'registration');

        return [
            'user' => $user,
            'message' => __('user_auth.registered_successfully'),
        ];
    }

    /**
     * Verify OTP code for phone registration.
     */
    public function verifyOtp(array $data): array
    {
        $user = User::where('phone', $data['phone'])->firstOrFail();

        $isValid = $this->otpService->verify($data['phone'], $data['code'], 'registration');

        if (! $isValid) {
            throw ValidationException::withMessages([
                'code' => [__('user_auth.invalid_or_expired_otp')],
            ]);
        }

        $user->update(['phone_verified_at' => now()]);

        $token = auth('api')->login($user);

        return [
            'user' => $user,
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
        ];
    }

    /**
     * Resend registration OTP.
     */
    public function resendOtp(array $data): void
    {
        $user = User::where('phone', $data['phone'])->firstOrFail();
        $this->otpService->generate($user->phone, 'registration');
    }

    /**
     * Authenticate user with National ID & Password.
     */
    public function login(array $credentials): array
    {
        $user = User::where('national_id', $credentials['national_id'])->first();

        if (! $user || ! Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'national_id' => [__('user_auth.invalid_credentials')],
            ]);
        }

        if (! $user->phone_verified_at) {
            throw ValidationException::withMessages([
                'phone' => [__('user_auth.phone_not_verified')],
            ]);
        }

        $token = auth('api')->login($user);

        return [
            'user' => $user,
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
        ];
    }

    /**
     * Forgot Password - Generate OTP using phone or national_id.
     */
    public function forgotPassword(array $data): void
    {
        $identifier = $data['identifier'];
        $user = User::where('phone', $identifier)
            ->orWhere('national_id', $identifier)
            ->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'identifier' => [__('user_auth.user_not_found')],
            ]);
        }

        $this->otpService->generate($user->phone, 'password_reset');
    }

    /**
     * Verify Reset Password OTP.
     */
    public function verifyResetOtp(array $data): void
    {
        $identifier = $data['identifier'];
        $user = User::where('phone', $identifier)
            ->orWhere('national_id', $identifier)
            ->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'identifier' => [__('user_auth.user_not_found')],
            ]);
        }

        $isValid = $this->otpService->verify($user->phone, $data['code'], 'password_reset');

        if (! $isValid) {
            throw ValidationException::withMessages([
                'code' => [__('user_auth.invalid_or_expired_otp')],
            ]);
        }
    }

    /**
     * Reset Password using OTP.
     */
    public function resetPassword(array $data): void
    {
        $identifier = $data['identifier'];
        $user = User::where('phone', $identifier)
            ->orWhere('national_id', $identifier)
            ->first();

        if (! $user) {
            throw ValidationException::withMessages([
                'identifier' => [__('user_auth.user_not_found')],
            ]);
        }

        $isValid = $this->otpService->verify($user->phone, $data['code'], 'password_reset');

        if (! $isValid) {
            throw ValidationException::withMessages([
                'code' => [__('user_auth.invalid_or_expired_otp')],
            ]);
        }

        $user->update(['password' => $data['password']]);
    }

    /**
     * Logout user.
     */
    public function logout(): void
    {
        auth('api')->logout();
    }

    /**
     * Refresh JWT token.
     */
    public function refresh(): array
    {
        $token = auth('api')->refresh();
        $user = auth('api')->user();

        return [
            'user' => $user,
            'token' => $token,
            'token_type' => 'bearer',
            'expires_in' => auth('api')->factory()->getTTL() * 60,
        ];
    }
}
