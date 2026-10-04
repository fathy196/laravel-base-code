<?php

namespace App\Http\Resources\Api\V1\Admin\Auth;

use App\Http\Resources\Api\V1\Admin\Profile\AdminResource;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class AdminAuthResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'admin' => AdminResource::make($this['admin'] ?? $this->resource['admin']),
            'access_token' => $this['token'] ?? $this->resource['token'],
            'token_type' => 'bearer',
            'expires_in' => $this['expires_in'] ?? $this->resource['expires_in'],
        ];
    }
}
