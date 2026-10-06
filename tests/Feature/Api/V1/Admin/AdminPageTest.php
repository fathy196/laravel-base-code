<?php

namespace Tests\Feature\Api\V1\Admin;

use App\Models\Admin;
use App\Models\Language;
use App\Models\Page;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminPageTest extends TestCase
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

    public function test_admin_can_create_static_page_with_translations_and_items(): void
    {
        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
        ])->postJson('/api/v1/admin/pages', [
            'key' => 'privacy-policy',
            'is_active' => true,
            'sort_order' => 1,
            'translations' => [
                [
                    'language_id' => $this->en->id,
                    'title' => 'Privacy Policy',
                    'description' => 'Privacy policy content in English',
                ],
                [
                    'language_id' => $this->ar->id,
                    'title' => 'سياسة الخصوصية',
                    'description' => 'محتوى سياسة الخصوصية بالعربية',
                ],
            ],
            'items' => [
                [
                    'sort_order' => 1,
                    'is_active' => true,
                    'translations' => [
                        [
                            'language_id' => $this->en->id,
                            'title' => 'Data Usage',
                            'description' => 'Details about data usage',
                        ],
                        [
                            'language_id' => $this->ar->id,
                            'title' => 'استخدام البيانات',
                            'description' => 'تفاصيل حول استخدام البيانات',
                        ],
                    ],
                ],
            ],
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonFragment([
                'key' => 'privacy-policy',
                'title' => 'Privacy Policy',
            ]);

        $this->assertDatabaseHas('pages', ['key' => 'privacy-policy']);
        $this->assertDatabaseHas('page_translations', ['title' => 'Privacy Policy']);
        $this->assertDatabaseHas('page_translations', ['title' => 'سياسة الخصوصية']);
        $this->assertDatabaseHas('page_item_translations', ['title' => 'Data Usage']);
    }

    public function test_admin_can_toggle_page_status(): void
    {
        $page = Page::create(['key' => 'terms-conditions', 'is_active' => true]);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
        ])->patchJson("/api/v1/admin/pages/{$page->id}/toggle");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseHas('pages', ['id' => $page->id, 'is_active' => false]);
    }

    public function test_admin_can_delete_page(): void
    {
        $page = Page::create(['key' => 'about-us', 'is_active' => true]);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
        ])->deleteJson("/api/v1/admin/pages/{$page->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseMissing('pages', ['id' => $page->id]);
    }
}
