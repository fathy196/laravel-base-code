<?php

namespace App\Http\Resources\Api\V1\Admin\Notification;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class NotificationResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $data = $this->data ?? [];
        $titleKey = $data['title_key'] ?? '';
        $messageKey = $data['message_key'] ?? '';
        $params = $data['params'] ?? [];

        $titleAr = $titleKey ? __($titleKey, $params, 'ar') : '';
        $titleEn = $titleKey ? __($titleKey, $params, 'en') : '';
        $messageAr = $messageKey ? __($messageKey, $params, 'ar') : '';
        $messageEn = $messageKey ? __($messageKey, $params, 'en') : '';

        $locale = app()->getLocale();
        $title = $locale === 'ar' ? $titleAr : $titleEn;
        $message = $locale === 'ar' ? $messageAr : $messageEn;

        return [
            'id' => $this->id,
            'type' => $this->type,
            'title_key' => $titleKey,
            'message_key' => $messageKey,
            'title' => $title,
            'message' => $message,
            'title_ar' => $titleAr,
            'title_en' => $titleEn,
            'message_ar' => $messageAr,
            'message_en' => $messageEn,
            'params' => $params,
            'icon' => $data['icon'] ?? null,
            'icon_color' => $data['icon_color'] ?? null,
            'event_type' => $data['event_type'] ?? null,
            'event_id' => $data['event_id'] ?? null,
            'read_at' => $this->read_at ? $this->read_at->toIso8601String() : null,
            'is_read' => $this->read_at !== null,
            'created_at' => $this->created_at ? $this->created_at->toIso8601String() : null,
        ];
    }
}
