<?php

namespace App\Http\Resources\Api\V1\Admin\InquiryType;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class InquiryTypeResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'key' => $this->key,
            'name' => $this->getNameByLocale(),
            'is_active' => $this->is_active,
            'sort_order' => $this->sort_order,
            'translations' => $this->whenLoaded('translations', function () {
                return $this->translations->map(function ($trans) {
                    return [
                        'language_id' => $trans->language_id,
                        'language_code' => $trans->language?->code,
                        'name' => $trans->name,
                    ];
                });
            }),
            'created_at' => $this->created_at?->toDateTimeString(),
            'updated_at' => $this->updated_at?->toDateTimeString(),
        ];
    }
}
