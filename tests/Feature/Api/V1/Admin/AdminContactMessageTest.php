<?php

namespace Tests\Feature\Api\V1\Admin;

use App\Models\Admin;
use App\Models\ContactMessage;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminContactMessageTest extends TestCase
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

    public function test_admin_can_list_contact_messages(): void
    {
        ContactMessage::create([
            'name' => 'Sara Client',
            'phone' => '0509988776',
            'inquiry_type' => 'complaint',
            'message' => 'Service feedback',
        ]);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
        ])->getJson('/api/v1/admin/contact-messages');

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonFragment([
                'name' => 'Sara Client',
                'inquiry_type' => 'complaint',
            ]);
    }

    public function test_admin_can_show_contact_message_details(): void
    {
        $message = ContactMessage::create([
            'name' => 'Ali AdminTest',
            'phone' => '0501122334',
            'inquiry_type' => 'general',
            'message' => 'Details check',
        ]);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
        ])->getJson("/api/v1/admin/contact-messages/{$message->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonFragment([
                'id' => $message->id,
                'name' => 'Ali AdminTest',
            ]);
    }

    public function test_admin_can_update_message_status_to_closed(): void
    {
        $message = ContactMessage::create([
            'name' => 'Tariq User',
            'phone' => '0507766554',
            'inquiry_type' => 'technical_support',
            'message' => 'Cannot log in',
            'status' => 'pending',
        ]);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
        ])->patchJson("/api/v1/admin/contact-messages/{$message->id}/status", [
            'status' => 'closed',
            'admin_notes' => 'Password reset sent to user',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ])
            ->assertJsonFragment([
                'status' => 'closed',
                'admin_notes' => 'Password reset sent to user',
            ]);

        $this->assertDatabaseHas('contact_messages', [
            'id' => $message->id,
            'status' => 'closed',
        ]);
    }

    public function test_admin_can_delete_contact_message(): void
    {
        $message = ContactMessage::create([
            'name' => 'To Delete',
            'phone' => '0500000000',
            'inquiry_type' => 'general',
            'message' => 'Remove me',
        ]);

        $response = $this->withHeaders([
            'Authorization' => "Bearer {$this->token}",
        ])->deleteJson("/api/v1/admin/contact-messages/{$message->id}");

        $response->assertStatus(200)
            ->assertJson([
                'success' => true,
            ]);

        $this->assertDatabaseMissing('contact_messages', [
            'id' => $message->id,
        ]);
    }
}
