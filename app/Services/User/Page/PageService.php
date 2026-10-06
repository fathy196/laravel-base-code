<?php

namespace App\Services\User\Page;

use App\Models\Page;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class PageService
{
    public function list(int|string $perPage = 15): LengthAwarePaginator
    {
        $query = Page::query()
            ->where('is_active', true)
            ->with(['translations.language', 'image'])
            ->orderBy('sort_order', 'asc');

        $perPageCount = ($perPage === 'all')
            ? max(1, (clone $query)->count())
            : (int) $perPage;

        return $query->paginate($perPageCount);
    }

    public function findByKey(string $key): Page
    {
        return Page::with([
            'translations.language',
            'image',
            'items' => function ($q) {
                $q->where('is_active', true)->orderBy('sort_order', 'asc');
            },
            'items.translations.language',
            'items.image',
        ])
            ->where('key', $key)
            ->where('is_active', true)
            ->firstOrFail();
    }
}
