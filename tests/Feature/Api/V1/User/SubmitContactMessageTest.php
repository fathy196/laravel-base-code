<?php

namespace Tests\Feature\Api\V1\User;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SubmitContactMessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_submit_contact_message(): void
    {
        $response = $this->postJson('/api/v1/user/contact-messages', [
            'name' => 'John Guest',
            'phone' => '0501112233',
            'inquiry_type' => 'insurance_request',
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
                'inquiry_type' => 'insurance_request',
                'order_number' => 'ORD-100',
                'status' => 'pending',
            ]);

        $this->assertDatabaseHas('contact_messages', [
            'name' => 'John Guest',
            'phone' => '0501112233',
            'inquiry_type' => 'insurance_request',
        ]);
    }

    public function test_guest_validation_requires_name_and_phone(): void
    {
        $response = $this->postJson('/api/v1/user/contact-messages', [
            'inquiry_type' => 'general',
            'message' => 'Some message',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'phone']);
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
            'inquiry_type' => 'technical_support',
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
                'inquiry_type' => 'technical_support',
            ]);

        $this->assertDatabaseHas('contact_messages', [
            'user_id' => $user->id,
            'name' => 'Logged User',
            'phone' => '0559990011',
        ]);
    }

    public function test_authenticated_user_can_list_their_contact_messages(): void
    {
        $user = User::factory()->create();
        $token = auth('api')->login($user);

        $this->withHeaders(['Authorization' => "Bearer {$token}"])
            ->postJson('/api/v1/user/contact-messages', [
                'inquiry_type' => 'general',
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
                'inquiry_type' => 'general',
                'message' => 'User ticket 1',
            ]);
    }
}
