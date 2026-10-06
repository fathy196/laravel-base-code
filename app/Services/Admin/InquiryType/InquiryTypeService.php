<?php

namespace App\Services\Admin\InquiryType;

use App\Models\InquiryType;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\DB;

class InquiryTypeService
{
    public function list(array $filters = [], int|string $perPage = 15): LengthAwarePaginator
    {
        $query = InquiryType::query();

        if (isset($filters['is_active'])) {
            $query->where('is_active', filter_var($filters['is_active'], FILTER_VALIDATE_BOOLEAN));
        }

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('key', 'like', "%{$search}%")
                    ->orWhereHas('translations', function ($t) use ($search) {
                        $t->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $perPageCount = ($perPage === 'all')
            ? max(1, (clone $query)->count())
            : (int) $perPage;

        return $query->with(['translations.language'])
            ->orderBy('sort_order', 'asc')
            ->latest('id')
            ->paginate($perPageCount);
    }

    public function findById(int $id): InquiryType
    {
        return InquiryType::with(['translations.language'])->findOrFail($id);
    }

    public function store(array $data): InquiryType
    {
        return DB::transaction(function () use ($data) {
            $inquiryType = InquiryType::create([
                'key' => $data['key'] ?? null,
                'is_active' => $data['is_active'] ?? true,
                'sort_order' => $data['sort_order'] ?? 0,
            ]);

            if (! empty($data['translations'])) {
                foreach ($data['translations'] as $translation) {
                    $inquiryType->translations()->create([
                        'language_id' => $translation['language_id'],
                        'name' => $translation['name'],
                    ]);
                }
            }

            return $inquiryType->fresh(['translations.language']);
        });
    }

    public function update(int $id, array $data): InquiryType
    {
        return DB::transaction(function () use ($id, $data) {
            $inquiryType = InquiryType::findOrFail($id);

            $inquiryType->update(array_filter([
                'key' => $data['key'] ?? null,
                'is_active' => isset($data['is_active']) ? filter_var($data['is_active'], FILTER_VALIDATE_BOOLEAN) : null,
                'sort_order' => $data['sort_order'] ?? null,
            ], fn ($val) => $val !== null));

            if (! empty($data['translations'])) {
                foreach ($data['translations'] as $translation) {
                    $inquiryType->translations()->updateOrCreate(
                        ['language_id' => $translation['language_id']],
                        ['name' => $translation['name']]
                    );
                }
            }

            return $inquiryType->fresh(['translations.language']);
        });
    }

    public function toggleStatus(int $id): InquiryType
    {
        $inquiryType = InquiryType::findOrFail($id);
        $inquiryType->update(['is_active' => ! $inquiryType->is_active]);

        return $inquiryType->fresh(['translations.language']);
    }

    public function delete(int $id): bool
    {
        $inquiryType = InquiryType::findOrFail($id);

        return (bool) $inquiryType->delete();
    }
}
