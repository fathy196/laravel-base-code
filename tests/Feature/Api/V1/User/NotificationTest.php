<?php

namespace Tests\Feature\Api\V1\User;

use App\Models\User;
use App\Notifications\RealtimeNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_list_notifications(): void
    {
        $user = User::factory()->create();
        $user->notify(new RealtimeNotification('notification.booking_created_title', 'notification.booking_created_message', ['booking_number' => '#1001']));

        $response = $this->actingAs($user, 'api')
            ->getJson('/api/v1/user/notifications');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'data');
    }

    public function test_user_can_get_unread_count(): void
    {
        $user = User::factory()->create();
        $user->notify(new RealtimeNotification('notification.booking_created_title', 'notification.booking_created_message'));

        $response = $this->actingAs($user, 'api')
            ->getJson('/api/v1/user/notifications/unread-count');

        $response->assertStatus(200)
            ->assertJsonPath('data.unread_count', 1);
    }

    public function test_user_can_mark_notification_as_read(): void
    {
        $user = User::factory()->create();
        $user->notify(new RealtimeNotification('notification.booking_created_title', 'notification.booking_created_message'));
        $notification = $user->unreadNotifications()->first();

        $response = $this->actingAs($user, 'api')
            ->patchJson("/api/v1/user/notifications/{$notification->id}/read");

        $response->assertStatus(200);
        $this->assertEquals(0, $user->fresh()->unreadNotifications()->count());
    }

    public function test_user_can_mark_all_notifications_as_read(): void
    {
        $user = User::factory()->create();
        $user->notify(new RealtimeNotification('notification.booking_created_title', 'notification.booking_created_message'));
        $user->notify(new RealtimeNotification('notification.booking_created_title', 'notification.booking_created_message'));

        $response = $this->actingAs($user, 'api')
            ->patchJson('/api/v1/user/notifications/read-all');

        $response->assertStatus(200);
        $this->assertEquals(0, $user->fresh()->unreadNotifications()->count());
    }

    public function test_user_can_delete_notification(): void
    {
        $user = User::factory()->create();
        $user->notify(new RealtimeNotification('notification.booking_created_title', 'notification.booking_created_message'));
        $notification = $user->notifications()->first();

        $response = $this->actingAs($user, 'api')
            ->deleteJson("/api/v1/user/notifications/{$notification->id}");

        $response->assertStatus(200);
        $this->assertEquals(0, $user->notifications()->count());
    }

    public function test_user_can_delete_all_notifications(): void
    {
        $user = User::factory()->create();
        $user->notify(new RealtimeNotification('notification.booking_created_title', 'notification.booking_created_message'));

        $response = $this->actingAs($user, 'api')
            ->deleteJson('/api/v1/user/notifications');

        $response->assertStatus(200);
        $this->assertEquals(0, $user->notifications()->count());
    }

    public function test_user_can_toggle_notification_preference(): void
    {
        $user = User::factory()->create(['receives_notifications' => true]);

        $response = $this->actingAs($user, 'api')
            ->patchJson('/api/v1/user/notifications/toggle-preference');

        $response->assertStatus(200)
            ->assertJsonPath('data.receives_notifications', false);

        $this->assertFalse($user->fresh()->receives_notifications);
    }
}
