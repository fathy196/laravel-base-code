<?php

namespace Tests\Feature\Api\V1\User;

use App\Models\Language;
use App\Models\Page;
use App\Models\Setting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserStaticPageTest extends TestCase
{
    use RefreshDatabase;

    protected Language $en;

    protected Language $ar;

    protected function setUp(): void
    {
        parent::setUp();

        $this->en = Language::create(['code' => 'en', 'name' => 'English', 'is_active' => true, 'is_default' => true]);
        $this->ar = Language::create(['code' => 'ar', 'name' => 'Arabic', 'is_active' => true, 'is_default' => false]);
    }

    public function test_user_can_fetch_public_setting_by_key(): void
    {
        Setting::create([
            'key' => 'system_email',
            'value' => 'contact@alwathiqa.com',
            'type' => 'text',
            'group' => 'contact',
            'is_public' => true,
        ]);

        $response = $this->getJson('/api/v1/user/settings/system_email');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'key' => 'system_email',
                    'value' => 'contact@alwathiqa.com',
                ],
            ]);
    }

    public function test_user_can_fetch_static_page_by_key_localized(): void
    {
        $page = Page::create(['key' => 'privacy-policy', 'is_active' => true]);

        $page->translations()->create([
            'language_id' => $this->en->id,
            'title' => 'Privacy Policy',
            'description' => 'English privacy content',
        ]);

        $page->translations()->create([
            'language_id' => $this->ar->id,
            'title' => 'سياسة الخصوصية',
            'description' => 'محتوى الخصوصية بالعربية',
        ]);

        $item = $page->items()->create(['sort_order' => 1, 'is_active' => true]);
        $item->translations()->create([
            'language_id' => $this->en->id,
            'title' => 'Step 1: Introduction',
            'description' => 'First step text',
        ]);
        $item->translations()->create([
            'language_id' => $this->ar->id,
            'title' => 'الخطوة 1: مقدمة',
            'description' => 'نص الخطوة الأولى',
        ]);

        // Request in English
        $responseEn = $this->withHeaders(['Accept-Language' => 'en'])
            ->getJson('/api/v1/user/pages/privacy-policy');

        $responseEn->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'key' => 'privacy-policy',
                    'title' => 'Privacy Policy',
                    'description' => 'English privacy content',
                    'items' => [
                        [
                            'title' => 'Step 1: Introduction',
                            'description' => 'First step text',
                        ],
                    ],
                ],
            ]);

        // Request in Arabic
        $responseAr = $this->withHeaders(['Accept-Language' => 'ar'])
            ->getJson('/api/v1/user/pages/privacy-policy');

        $responseAr->assertStatus(200)
            ->assertJson([
                'success' => true,
                'data' => [
                    'key' => 'privacy-policy',
                    'title' => 'سياسة الخصوصية',
                    'description' => 'محتوى الخصوصية بالعربية',
                    'items' => [
                        [
                            'title' => 'الخطوة 1: مقدمة',
                            'description' => 'نص الخطوة الأولى',
                        ],
                    ],
                ],
            ]);
    }
}
