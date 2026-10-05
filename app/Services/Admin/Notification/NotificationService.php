<?php

namespace App\Services\Admin\Notification;

use App\Models\Admin;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NotificationService
{
    /**
     * Get paginated notifications for admin.
     */
    public function list(Admin $admin, int|string $perPage = 15): LengthAwarePaginator
    {
        $query = $admin->notifications();

        $perPageCount = ($perPage === 'all')
            ? max(1, (clone $query)->count())
            : (int) $perPage;

        return $query->latest()->paginate($perPageCount);
    }

    /**
     * Get unread notifications count for admin.
     */
    public function unreadCount(Admin $admin): int
    {
        return $admin->unreadNotifications()->count();
    }

    /**
     * Mark single notification as read.
     */
    public function markAsRead(Admin $admin, string $notificationId): void
    {
        $notification = $admin->notifications()->where('id', $notificationId)->firstOrFail();
        $notification->markAsRead();
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead(Admin $admin): void
    {
        $admin->unreadNotifications->markAsRead();
    }

    /**
     * Delete single notification.
     */
    public function delete(Admin $admin, string $notificationId): void
    {
        $notification = $admin->notifications()->where('id', $notificationId)->firstOrFail();
        $notification->delete();
    }

    /**
     * Delete all notifications.
     */
    public function deleteAll(Admin $admin): void
    {
        $admin->notifications()->delete();
    }

    /**
     * Toggle receives_notifications preference for admin.
     */
    public function togglePreference(Admin $admin): bool
    {
        $admin->receives_notifications = ! $admin->receives_notifications;
        $admin->save();

        return $admin->receives_notifications;
    }
}
