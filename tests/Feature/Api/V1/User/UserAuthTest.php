<?php

namespace Tests\Feature\Api\V1\User;

use App\Models\User;
use App\Services\Common\OtpService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_and_receives_otp(): void
    {
        $response = $this->postJson('/api/v1/user/auth/register', [
            'national_id' => '1098765432',
            'name' => 'Ahmed Hasan',
            'email' => 'ahmed@example.com',
            'phone' => '+966500000000',
            'password' => 'password123',
        ]);

        $response->assertStatus(201)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.phone_verified', false);

        $this->assertDatabaseHas('users', [
            'national_id' => '1098765432',
            'email' => 'ahmed@example.com',
        ]);

        $this->assertDatabaseHas('otp_codes', [
            'identifier' => '+966500000000',
            'code' => '1111',
            'type' => 'registration',
        ]);
    }

    public function test_user_can_verify_otp_and_login(): void
    {
        $user = User::factory()->create([
            'phone' => '+966500000000',
            'phone_verified_at' => null,
        ]);

        app(OtpService::class)->generate($user->phone, 'registration');

        $response = $this->postJson('/api/v1/user/auth/verify-otp', [
            'phone' => '+966500000000',
            'code' => '1111',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['token', 'token_type', 'expires_in', 'user']]);

        $this->assertNotNull($user->fresh()->phone_verified_at);
    }

    public function test_user_cannot_login_with_unverified_phone(): void
    {
        $user = User::factory()->create([
            'national_id' => '1098765432',
            'password' => bcrypt('password123'),
            'phone_verified_at' => null,
        ]);

        $response = $this->postJson('/api/v1/user/auth/login', [
            'national_id' => '1098765432',
            'password' => 'password123',
        ]);

        $response->assertStatus(422);
    }

    public function test_user_can_login_with_national_id_and_password(): void
    {
        $user = User::factory()->create([
            'national_id' => '1098765432',
            'password' => bcrypt('password123'),
            'phone_verified_at' => now(),
        ]);

        $response = $this->postJson('/api/v1/user/auth/login', [
            'national_id' => '1098765432',
            'password' => 'password123',
        ]);

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonStructure(['data' => ['token', 'token_type', 'user']]);
    }

    public function test_user_can_forgot_and_reset_password(): void
    {
        $user = User::factory()->create([
            'phone' => '+966500000000',
            'national_id' => '1098765432',
            'password' => bcrypt('oldpassword'),
            'phone_verified_at' => now(),
        ]);

        $forgotResponse = $this->postJson('/api/v1/user/auth/forgot-password', [
            'identifier' => '+966500000000',
        ]);
        $forgotResponse->assertStatus(200);

        $resetResponse = $this->postJson('/api/v1/user/auth/reset-password', [
            'identifier' => '+966500000000',
            'code' => '1111',
            'password' => 'newpassword123',
            'password_confirmation' => 'newpassword123',
        ]);
        $resetResponse->assertStatus(200);

        $loginResponse = $this->postJson('/api/v1/user/auth/login', [
            'national_id' => '1098765432',
            'password' => 'newpassword123',
        ]);
        $loginResponse->assertStatus(200);
    }
}
