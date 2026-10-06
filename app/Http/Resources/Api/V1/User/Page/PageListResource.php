<?php

namespace App\Http\Resources\Api\V1\User\Page;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageListResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'key' => $this->key,
            'title' => $this->getTitleByLocale(),
            'image_url' => $this->image_url,
        ];
    }
}
