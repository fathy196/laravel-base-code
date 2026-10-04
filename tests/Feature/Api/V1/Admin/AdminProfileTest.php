<?php

namespace Tests\Feature\Api\V1\Admin;

use App\Models\Admin;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_unauthenticated_admin_cannot_access_profile(): void
    {
        $this->getJson('/api/v1/admin/profile')->assertStatus(401);
        $this->putJson('/api/v1/admin/profile', ['name' => 'Test'])->assertStatus(401);
    }

    public function test_authenticated_admin_can_view_profile(): void
    {
        $admin = Admin::factory()->create([
            'name' => 'Original Admin',
            'email' => 'admin@example.com',
        ]);

        $token = auth('admin')->login($admin);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
        ])->getJson('/api/v1/admin/profile');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $admin->id,
                    'name' => 'Original Admin',
                    'email' => 'admin@example.com',
                    'is_active' => true,
                ],
            ]);
    }

    public function test_authenticated_admin_can_update_name_and_email(): void
    {
        $admin = Admin::factory()->create([
            'name' => 'Original Name',
            'email' => 'original@example.com',
        ]);

        $token = auth('admin')->login($admin);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
        ])->putJson('/api/v1/admin/profile', [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'id' => $admin->id,
                    'name' => 'Updated Name',
                    'email' => 'updated@example.com',
                ],
            ]);

        $this->assertDatabaseHas('admins', [
            'id' => $admin->id,
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
        ]);
    }

    public function test_admin_cannot_update_email_to_already_taken_email(): void
    {
        Admin::factory()->create(['email' => 'taken@example.com']);
        $admin = Admin::factory()->create(['email' => 'current@example.com']);

        $token = auth('admin')->login($admin);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
        ])->putJson('/api/v1/admin/profile', [
            'name' => 'New Name',
            'email' => 'taken@example.com',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['email']);
    }

    public function test_admin_can_update_profile_keeping_same_email(): void
    {
        $admin = Admin::factory()->create([
            'name' => 'Current Name',
            'email' => 'current@example.com',
        ]);

        $token = auth('admin')->login($admin);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
        ])->putJson('/api/v1/admin/profile', [
            'name' => 'Brand New Name',
            'email' => 'current@example.com',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'name' => 'Brand New Name',
                    'email' => 'current@example.com',
                ],
            ]);
    }

    public function test_admin_can_update_password_with_confirmation(): void
    {
        $admin = Admin::factory()->create([
            'email' => 'admin@example.com',
            'password' => Hash::make('oldPassword123'),
        ]);

        $token = auth('admin')->login($admin);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
        ])->putJson('/api/v1/admin/profile', [
            'name' => $admin->name,
            'email' => $admin->email,
            'password' => 'newPassword123',
            'password_confirmation' => 'newPassword123',
        ]);

        $response->assertStatus(200);

        $admin->refresh();
        $this->assertTrue(Hash::check('newPassword123', $admin->password));
    }

    public function test_admin_password_update_fails_if_confirmation_mismatches(): void
    {
        $admin = Admin::factory()->create();
        $token = auth('admin')->login($admin);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
        ])->putJson('/api/v1/admin/profile', [
            'name' => $admin->name,
            'email' => $admin->email,
            'password' => 'newPassword123',
            'password_confirmation' => 'differentPassword',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['password']);
    }
}
