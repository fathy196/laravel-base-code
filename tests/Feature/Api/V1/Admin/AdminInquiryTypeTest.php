<?php

namespace Tests\Feature\Api\V1\Admin;

use App\Models\Admin;
use App\Models\InquiryType;
use App\Models\Language;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminInquiryTypeTest extends TestCase
{
    use RefreshDatabase;

    protected Admin $admin;

    protected string $token;

    protected Language $en;

    protected Language $ar;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = Admin::factory()->create(['is_active' => true]);
        $this->token = auth('admin')->login($this->admin);

        $this->en = Language::create(['code' => 'en', 'name' => 'English', 'is_active' => true, 'is_default' => true]);
        $this->ar = Language::create(['code' => 'ar', 'name' => 'Arabic', 'is_active' => true, 'is_default' => false]);
    }

    public function test_admin_can_create_inquiry_type_with_translations(): void
    {
        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
        ])->postJson('/api/v1/admin/inquiry-types', [
            'key' => 'insurance_request',
            'is_active' => true,
            'sort_order' => 1,
            'translations' => [
                [
                    'language_id' => $this->en->id,
                    'name' => 'Insurance Request',
                ],
                [
                    'language_id' => $this->ar->id,
                    'name' => 'طلب تأمين',
                ],
            ],
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonFragment([
                'key' => 'insurance_request',
                'name' => 'Insurance Request',
            ]);

        $this->assertDatabaseHas('inquiry_types', ['key' => 'insurance_request']);
        $this->assertDatabaseHas('inquiry_type_translations', ['name' => 'Insurance Request']);
        $this->assertDatabaseHas('inquiry_type_translations', ['name' => 'طلب تأمين']);
    }

    public function test_admin_can_toggle_inquiry_type_status(): void
    {
        $type = InquiryType::create(['key' => 'claim', 'is_active' => true]);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
        ])->patchJson("/api/v1/admin/inquiry-types/{$type->id}/toggle");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseHas('inquiry_types', ['id' => $type->id, 'is_active' => false]);
    }

    public function test_admin_can_delete_inquiry_type(): void
    {
        $type = InquiryType::create(['key' => 'temp', 'is_active' => true]);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
        ])->deleteJson("/api/v1/admin/inquiry-types/{$type->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseMissing('inquiry_types', ['id' => $type->id]);
    }
}
