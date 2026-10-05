<?php

namespace App\Services\User\Notification;

use App\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class NotificationService
{
    /**
     * Get paginated notifications for user.
     */
    public function list(User $user, int|string $perPage = 15): LengthAwarePaginator
    {
        $query = $user->notifications();

        $perPageCount = ($perPage === 'all')
            ? max(1, (clone $query)->count())
            : (int) $perPage;

        return $query->latest()->paginate($perPageCount);
    }

    /**
     * Get unread notifications count for user.
     */
    public function unreadCount(User $user): int
    {
        return $user->unreadNotifications()->count();
    }

    /**
     * Mark single notification as read.
     */
    public function markAsRead(User $user, string $notificationId): void
    {
        $notification = $user->notifications()->where('id', $notificationId)->firstOrFail();
        $notification->markAsRead();
    }

    /**
     * Mark all notifications as read.
     */
    public function markAllAsRead(User $user): void
    {
        $user->unreadNotifications->markAsRead();
    }

    /**
     * Delete single notification.
     */
    public function delete(User $user, string $notificationId): void
    {
        $notification = $user->notifications()->where('id', $notificationId)->firstOrFail();
        $notification->delete();
    }

    /**
     * Delete all notifications.
     */
    public function deleteAll(User $user): void
    {
        $user->notifications()->delete();
    }

    /**
     * Toggle receives_notifications preference for user.
     */
    public function togglePreference(User $user): bool
    {
        $user->receives_notifications = ! $user->receives_notifications;
        $user->save();

        return $user->receives_notifications;
    }
}
