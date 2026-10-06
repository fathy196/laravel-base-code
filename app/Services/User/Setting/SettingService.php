<?php

namespace App\Services\User\Setting;

use App\Models\Setting;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class SettingService
{
    public function list(array $filters = [], int|string $perPage = 15): LengthAwarePaginator
    {
        $query = Setting::query()->where('is_public', true);

        if (! empty($filters['group'])) {
            $query->where('group', $filters['group']);
        }

        $perPageCount = ($perPage === 'all')
            ? max(1, (clone $query)->count())
            : (int) $perPage;

        return $query->paginate($perPageCount);
    }

    public function findByKey(string $key): Setting
    {
        return Setting::where('key', $key)
            ->where('is_public', true)
            ->firstOrFail();
    }
}
