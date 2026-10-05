<?php

namespace App\Http\Resources\Api\V1\User\Auth;

use App\Http\Resources\Api\V1\User\Profile\UserResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserAuthResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'token' => $this->resource['token'] ?? null,
            'token_type' => $this->resource['token_type'] ?? 'bearer',
            'expires_in' => $this->resource['expires_in'] ?? null,
            'user' => UserResource::make($this->resource['user'] ?? null),
        ];
    }
}
