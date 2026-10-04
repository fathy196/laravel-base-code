<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPOpenSourceSaver\JWTAuth\Facades\JWTAuth;
use Tests\TestCase;

class JwtAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_jwt_token_generation_and_authentication(): void
    {
        $user = User::factory()->create([
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        $token = JWTAuth::fromUser($user);

        $this->assertNotEmpty($token);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
        ])->getJson('/api/v1/demo/products');

        $response->assertStatus(200);

        $authenticatedUser = auth('api')->authenticate($token);
        $this->assertEquals($user->id, $authenticatedUser->id);
    }
}
