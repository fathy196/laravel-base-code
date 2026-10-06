<?php

namespace Tests\Feature\Api\V1\User;

use App\Models\InquiryType;
use App\Models\Language;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubmitContactMessageTest extends TestCase
{
    use RefreshDatabase;

    protected InquiryType $inquiryType;

    protected function setUp(): void
    {
        parent::setUp();

        $en = Language::create(['code' => 'en', 'name' => 'English', 'is_active' => true]);
        $this->inquiryType = InquiryType::create(['key' => 'insurance_request', 'is_active' => true]);
        $this->inquiryType->translations()->create(['language_id' => $en->id, 'name' => 'Insurance Request']);
    }

    public function test_guest_can_submit_contact_message_with_inquiry_type_id(): void
    {
        $response = $this->postJson('/api/v1/user/contact-messages', [
            'name' => 'John Guest',
            'phone' => '0501112233',
            'inquiry_type_id' => $this->inquiryType->id,
            'order_number' => 'ORD-100',
            'message' => 'Hello, I have a question regarding plans.',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonFragment([
                'name' => 'John Guest',
                'phone' => '0501112233',
                'inquiry_type_id' => $this->inquiryType->id,
                'inquiry_type' => 'Insurance Request',
                'order_number' => 'ORD-100',
                'status' => 'pending',
            ]);

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'John Guest',
            'phone' => '0501112233',
            'inquiry_type_id' => $this->inquiryType->id,
        ]);
    }

    public function test_guest_validation_requires_name_and_phone_and_inquiry_type_id(): void
    {
        $response = $this->postJson('/api/v1/user/contact-messages', [
            'message' => 'Some message',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'phone', 'inquiry_type_id']);
    }

    public function test_authenticated_user_can_submit_contact_message_without_reentering_name_and_phone(): void
    {
        $user = User::factory()->create([
            'name' => 'Logged User',
            'phone' => '0559990011',
        ]);

        $token = auth('api')->login($user);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
        ])->postJson('/api/v1/user/contact-messages', [
            'inquiry_type_id' => $this->inquiryType->id,
            'order_number' => 'ORD-500',
            'message' => 'Technical support request message.',
        ]);

        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonFragment([
                'name' => 'Logged User',
                'phone' => '0559990011',
                'inquiry_type_id' => $this->inquiryType->id,
            ]);

        $this->assertDatabaseHas('contact_messages', [
            'user_id' => $user->id,
            'name' => 'Logged User',
            'phone' => '0559990011',
            'inquiry_type_id' => $this->inquiryType->id,
        ]);
    }

    public function test_authenticated_user_can_list_their_contact_messages(): void
    {
        $user = User::factory()->create();
        $token = auth('api')->login($user);

        $this->withHeaders(['Authorization' => "Bearer {$token}"])
            ->postJson('/api/v1/user/contact-messages', [
                'inquiry_type_id' => $this->inquiryType->id,
                'message' => 'User ticket 1',
            ]);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$token}",
        ])->getJson('/api/v1/user/contact-messages');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonFragment([
                'inquiry_type_id' => $this->inquiryType->id,
                'message' => 'User ticket 1',
            ]);
    }
}
