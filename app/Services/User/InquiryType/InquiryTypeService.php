<?php

namespace App\Services\User\InquiryType;

use App\Models\InquiryType;
use Illuminate\Database\Eloquent\Collection;

class InquiryTypeService
{
    public function listActive(): Collection
    {
        return InquiryType::with(['translations.language'])
            ->where('is_active', true)
            ->orderBy('sort_order', 'asc')
            ->get();
    }
}
