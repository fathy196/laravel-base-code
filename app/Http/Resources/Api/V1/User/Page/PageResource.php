<?php

namespace App\Http\Resources\Api\V1\User\Page;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'key' => $this->key,
            'title' => $this->getTitleByLocale(),
            'description' => $this->getDescriptionByLocale(),
            'meta_title' => $this->getMetaTitleByLocale(),
            'meta_description' => $this->getMetaDescriptionByLocale(),
            'image_url' => $this->image_url,
            'items' => PageItemResource::collection($this->whenLoaded('items')),
        ];
    }
}
