<?php

namespace App\Http\Resources\Api\V1\Admin\ContactMessage;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ContactMessageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'user_name' => $this->whenLoaded('user', fn () => $this->user?->name),
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'inquiry_type_id' => $this->inquiry_type_id,
            'inquiry_type' => $this->inquiryType?->getNameByLocale() ?? $this->inquiry_type,
            'order_number' => $this->order_number,
            'message' => $this->message,
            'status' => $this->status,
            'admin_notes' => $this->admin_notes,
            'replied_at' => $this->replied_at?->toDateTimeString(),
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
