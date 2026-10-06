<?php

namespace App\Services\Admin\Setting;

use App\Models\Setting;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class SettingService
{
    public function list(array $filters = [], int|string $perPage = 15): LengthAwarePaginator
    {
        $query = Setting::query();

        if (! empty($filters['group'])) {
            $query->where('group', $filters['group']);
        }

        if (isset($filters['is_public'])) {
            $query->where('is_public', filter_var($filters['is_public'], FILTER_VALIDATE_BOOLEAN));
        }

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('key', 'like', "%{$search}%")
                    ->orWhere('value', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        $perPageCount = ($perPage === 'all')
            ? max(1, (clone $query)->count())
            : (int) $perPage;

        return $query->latest('id')->paginate($perPageCount);
    }

    public function findByKey(string $key): Setting
    {
        return Setting::where('key', $key)->firstOrFail();
    }

    public function store(array $data): Setting
    {
        return Setting::create($data);
    }

    public function update(string $key, array $data): Setting
    {
        $setting = $this->findByKey($key);
        $setting->update($data);

        return $setting->fresh();
    }

    public function bulkUpdate(array $settingsData): int
    {
        return DB::transaction(function () use ($settingsData) {
            $count = 0;
            foreach ($settingsData as $item) {
                if (isset($item['key'])) {
                    Setting::where('key', $item['key'])->update([
                        'value' => $item['value'] ?? null,
                    ]);
                    $count++;
                }
            }

            return $count;
        });
    }

    public function delete(string $key): bool
    {
        $setting = $this->findByKey($key);

        return (bool) $setting->delete();
    }
}
