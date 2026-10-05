<?php

namespace Tests\Feature\Api\V1\User;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_get_profile(): void
    {
        $user = User::factory()->create([
            'national_id' => '1098765432',
            'phone' => '+966500000000',
        ]);

        $response = $this->actingAs($user, 'api')
            ->getJson('/api/v1/user/profile');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonPath('data.national_id', '1098765432')
            ->assertJsonPath('data.email', $user->email);
    }

    public function test_authenticated_user_can_update_profile(): void
    {
        $user = User::factory()->create([
            'name' => 'Original Name',
        ]);

        $response = $this->actingAs($user, 'api')
            ->putJson('/api/v1/user/profile', [
                'name' => 'Updated Name',
            ]);

        $response->assertStatus(200)
            ->assertJsonPath('data.name', 'Updated Name');

        $this->assertEquals('Updated Name', $user->fresh()->name);
    }
}
