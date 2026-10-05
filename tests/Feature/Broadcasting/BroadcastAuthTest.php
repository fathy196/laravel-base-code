<?php

namespace Tests\Feature\Broadcasting;

use App\Models\Admin;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BroadcastAuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_authenticate_on_user_channel(): void
    {
        $user = User::factory()->create();

        $response = $this->actingAs($user, 'api')
            ->postJson('/api/v1/broadcasting/auth', [
                'channel_name' => "private-App.Models.User.{$user->id}",
                'socket_id' => '1.1',
            ]);

        $response->assertStatus(200);
    }

    public function test_admin_can_authenticate_on_admin_channel(): void
    {
        $admin = Admin::factory()->create();

        $response = $this->actingAs($admin, 'admin')
            ->postJson('/api/v1/broadcasting/auth', [
                'channel_name' => "private-App.Models.Admin.{$admin->id}",
                'socket_id' => '1.1',
            ]);

        $response->assertStatus(200);
    }

    public function test_unauthenticated_request_is_rejected(): void
    {
        $response = $this->postJson('/api/v1/broadcasting/auth', [
            'channel_name' => 'private-App.Models.User.1',
            'socket_id' => '1.1',
        ]);

        $response->assertStatus(401);
    }
}
