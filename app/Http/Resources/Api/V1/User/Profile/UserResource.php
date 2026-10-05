<?php

namespace App\Http\Resources\Api\V1\User\Profile;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'national_id' => $this->national_id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'phone_verified' => $this->phone_verified_at !== null,
            'phone_verified_at' => $this->phone_verified_at ? $this->phone_verified_at->toIso8601String() : null,
            'receives_notifications' => (bool) $this->receives_notifications,
            'created_at' => $this->created_at ? $this->created_at->toIso8601String() : null,
        ];
    }
}
