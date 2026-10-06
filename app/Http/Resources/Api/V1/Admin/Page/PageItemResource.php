<?php

namespace App\Http\Resources\Api\V1\Admin\Page;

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
            'is_active' => $this->is_active,
            'image_url' => $this->image_url,
            'translations' => $this->whenLoaded('translations', function () {
                return $this->translations->map(function ($trans) {
                    return [
                        'language_id' => $trans->language_id,
                        'language_code' => $trans->language?->code,
                        'title' => $trans->title,
                        'description' => $trans->description,
                    ];
                });
            }),
        ];
    }
}
