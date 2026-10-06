<?php

namespace App\Http\Resources\Api\V1\User\Page;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageItemResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'title' => $this->getTitleByLocale(),
            'description' => $this->getDescriptionByLocale(),
            'sort_order' => $this->sort_order,
            'image_url' => $this->image_url,
        ];
    }
}
