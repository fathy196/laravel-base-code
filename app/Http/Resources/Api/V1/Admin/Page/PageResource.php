<?php

namespace App\Http\Resources\Api\V1\Admin\Page;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class PageResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'key' => $this->key,
            'title' => $this->getTitleByLocale(),
            'description' => $this->getDescriptionByLocale(),
            'meta_title' => $this->getMetaTitleByLocale(),
            'meta_description' => $this->getMetaDescriptionByLocale(),
            'is_active' => $this->is_active,
            'sort_order' => $this->sort_order,
            'image_url' => $this->image_url,
            'items' => PageItemResource::collection($this->whenLoaded('items')),
            'translations' => $this->whenLoaded('translations', function () {
                return $this->translations->map(function ($trans) {
                    return [
                        'language_id' => $trans->language_id,
                        'language_code' => $trans->language?->code,
                        'title' => $trans->title,
                        'description' => $trans->description,
                        'meta_title' => $trans->meta_title,
                        'meta_description' => $trans->meta_description,
                    ];
                });
            }),
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
