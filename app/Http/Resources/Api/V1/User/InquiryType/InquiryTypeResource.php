<?php

namespace App\Http\Resources\Api\V1\User\InquiryType;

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
        ];
    }
}
