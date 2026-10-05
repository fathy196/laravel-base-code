<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Notifications\Messages\BroadcastMessage;
use Illuminate\Notifications\Notification;

class RealtimeNotification extends Notification implements ShouldQueue
{
    use Queueable;

    /**
     * Create a new notification instance.
     */
    public function __construct(
        public string $titleKey,
        public string $messageKey,
        public array $params = [],
        public ?string $icon = null,
        public ?string $iconColor = null,
        public ?string $eventType = null,
        public int|string|null $eventId = null
    ) {}

    /**
     * Get the notification's delivery channels.
     *
     * @return array<int, string>
     */
    public function via(object $notifiable): array
    {
        // Respect user/admin notification preference if property exists
        if (isset($notifiable->receives_notifications) && ! $notifiable->receives_notifications) {
            return [];
        }

        return ['database', 'broadcast'];
    }

    /**
     * Get the array representation of the notification for database storage.
     *
     * @return array<string, mixed>
     */
    public function toDatabase(object $notifiable): array
    {
        return [
            'title_key' => $this->titleKey,
            'message_key' => $this->messageKey,
            'params' => $this->params,
            'icon' => $this->icon,
            'icon_color' => $this->iconColor,
            'event_type' => $this->eventType,
            'event_id' => $this->eventId,
        ];
    }

    /**
     * Get the broadcast representation of the notification.
     */
    public function toBroadcast(object $notifiable): BroadcastMessage
    {
        $titleAr = __($this->titleKey, $this->params, 'ar');
        $titleEn = __($this->titleKey, $this->params, 'en');
        $messageAr = __($this->messageKey, $this->params, 'ar');
        $messageEn = __($this->messageKey, $this->params, 'en');

        $locale = app()->getLocale();
        $title = $locale === 'ar' ? $titleAr : $titleEn;
        $message = $locale === 'ar' ? $messageAr : $messageEn;

        return new BroadcastMessage([
            'id' => $this->id,
            'title_key' => $this->titleKey,
            'message_key' => $this->messageKey,
            'title_ar' => $titleAr,
            'title_en' => $titleEn,
            'message_ar' => $messageAr,
            'message_en' => $messageEn,
            'title' => $title,
            'message' => $message,
            'params' => $this->params,
            'icon' => $this->icon,
            'icon_color' => $this->iconColor,
            'event_type' => $this->eventType,
            'event_id' => $this->eventId,
            'created_at' => now()->toIso8601String(),
        ]);
    }
}
