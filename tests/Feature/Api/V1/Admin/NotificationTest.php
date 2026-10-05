<?php

namespace Tests\Feature\Api\V1\Admin;

use App\Models\Admin;
use App\Notifications\RealtimeNotification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class NotificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_list_notifications(): void
    {
        $admin = Admin::factory()->create();
        $admin->notify(new RealtimeNotification('notification.new_booking_admin_title', 'notification.new_booking_admin_message', ['booking_number' => '#1001']));

        $response = $this->actingAs($admin, 'admin')
            ->getJson('/api/v1/admin/notifications');

        $response->assertStatus(200)
            ->assertJsonPath('success', true)
            ->assertJsonCount(1, 'data');
    }

    public function test_admin_can_get_unread_count(): void
    {
        $admin = Admin::factory()->create();
        $admin->notify(new RealtimeNotification('notification.new_booking_admin_title', 'notification.new_booking_admin_message'));

        $response = $this->actingAs($admin, 'admin')
            ->getJson('/api/v1/admin/notifications/unread-count');

        $response->assertStatus(200)
            ->assertJsonPath('data.unread_count', 1);
    }

    public function test_admin_can_mark_notification_as_read(): void
    {
        $admin = Admin::factory()->create();
        $admin->notify(new RealtimeNotification('notification.new_booking_admin_title', 'notification.new_booking_admin_message'));
        $notification = $admin->unreadNotifications()->first();

        $response = $this->actingAs($admin, 'admin')
            ->patchJson("/api/v1/admin/notifications/{$notification->id}/read");

        $response->assertStatus(200);
        $this->assertEquals(0, $admin->fresh()->unreadNotifications()->count());
    }

    public function test_admin_can_mark_all_notifications_as_read(): void
    {
        $admin = Admin::factory()->create();
        $admin->notify(new RealtimeNotification('notification.new_booking_admin_title', 'notification.new_booking_admin_message'));

        $response = $this->actingAs($admin, 'admin')
            ->patchJson('/api/v1/admin/notifications/read-all');

        $response->assertStatus(200);
        $this->assertEquals(0, $admin->fresh()->unreadNotifications()->count());
    }

    public function test_admin_can_delete_notification(): void
    {
        $admin = Admin::factory()->create();
        $admin->notify(new RealtimeNotification('notification.new_booking_admin_title', 'notification.new_booking_admin_message'));
        $notification = $admin->notifications()->first();

        $response = $this->actingAs($admin, 'admin')
            ->deleteJson("/api/v1/admin/notifications/{$notification->id}");

        $response->assertStatus(200);
        $this->assertEquals(0, $admin->notifications()->count());
    }

    public function test_admin_can_delete_all_notifications(): void
    {
        $admin = Admin::factory()->create();
        $admin->notify(new RealtimeNotification('notification.new_booking_admin_title', 'notification.new_booking_admin_message'));

        $response = $this->actingAs($admin, 'admin')
            ->deleteJson('/api/v1/admin/notifications');

        $response->assertStatus(200);
        $this->assertEquals(0, $admin->notifications()->count());
    }

    public function test_admin_can_toggle_notification_preference(): void
    {
        $admin = Admin::factory()->create(['receives_notifications' => true]);

        $response = $this->actingAs($admin, 'admin')
            ->patchJson('/api/v1/admin/notifications/toggle-preference');

        $response->assertStatus(200)
            ->assertJsonPath('data.receives_notifications', false);

        $this->assertFalse($admin->fresh()->receives_notifications);
    }
}
