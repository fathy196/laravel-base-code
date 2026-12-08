<?php

namespace Tests\Feature\Api\V1\Admin;

use App\Models\Admin;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminSettingTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;

    protected string $token;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::factory()->create(['is_active' => true]);
        $this->token = auth('admin')->login($this->admin);
    }

    public function test_admin_can_list_settings(): void
    {
        Setting::create([
            'key' => 'site_name',
            'value' => 'Example App',
            'type' => 'text',
            'group' => 'general',
            'is_public' => true,
        ]);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
        ])->getJson('/api/v1/admin/settings');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonFragment([
                'key' => 'site_name',
                'value' => 'Example App',
            ]);
    }

    public function test_admin_can_create_setting(): void
    {
        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
        ])->postJson('/api/v1/admin/settings', [
            'key' => 'support_phone',
            'value' => '+966500000000',
            'type' => 'text',
            'group' => 'contact',
            'is_public' => true,
            'description' => 'Support phone number',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonFragment([
                'key' => 'support_phone',
                'value' => '+966500000000',
            ]);

        $this->assertDatabaseHas('settings', [
            'key' => 'support_phone',
        ]);
    }

    public function test_admin_can_update_setting(): void
    {
        Setting::create([
            'key' => 'support_email',
            'value' => 'old@example.com',
        ]);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
        ])->putJson('/api/v1/admin/settings/support_email', [
            'value' => 'new@example.com',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonFragment([
                'key' => 'support_email',
                'value' => 'new@example.com',
            ]);

        $this->assertDatabaseHas('settings', [
            'key' => 'support_email',
            'value' => 'new@example.com',
        ]);
    }

    public function test_admin_can_bulk_update_settings(): void
    {
        Setting::create(['key' => 'key_1', 'value' => 'val_1']);
        Setting::create(['key' => 'key_2', 'value' => 'val_2']);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
        ])->postJson('/api/v1/admin/settings/bulk', [
            'settings' => [
                ['key' => 'key_1', 'value' => 'updated_val_1'],
                ['key' => 'key_2', 'value' => 'updated_val_2'],
            ],
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'updated_count' => 2,
                ],
            ]);

        $this->assertDatabaseHas('settings', ['key' => 'key_1', 'value' => 'updated_val_1']);
        $this->assertDatabaseHas('settings', ['key' => 'key_2', 'value' => 'updated_val_2']);
    }

    public function test_admin_can_delete_setting(): void
    {
        Setting::create(['key' => 'temp_key', 'value' => 'temp_val']);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
        ])->deleteJson('/api/v1/admin/settings/temp_key');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseMissing('settings', ['key' => 'temp_key']);
    }
}
