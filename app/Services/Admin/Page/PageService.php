<?php

namespace App\Services\Admin\Page;

use App\Models\Page;
use App\Models\PageItem;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class PageService
{
    public function list(array $filters = [], int|string $perPage = 15): LengthAwarePaginator
    {
        $query = Page::query()->withCount('items');

        if (isset($filters['is_active'])) {
            $query->where('is_active', filter_var($filters['is_active'], FILTER_VALIDATE_BOOLEAN));
        }

        if (! empty($filters['search'])) {
            $search = $filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('key', 'like', "%{$search}%")
                    ->orWhereHas('translations', function ($t) use ($search) {
                        $t->where('title', 'like', "%{$search}%");
                    });
            });
        }

        $perPageCount = ($perPage === 'all')
            ? max(1, (clone $query)->count())
            : (int) $perPage;

        return $query->with(['translations.language', 'image'])
            ->orderBy('sort_order', 'asc')
            ->latest('id')
            ->paginate($perPageCount);
    }

    public function findByIdOrKey(string|int $idOrKey): Page
    {
        return Page::with(['translations.language', 'image', 'items.translations.language', 'items.image'])
            ->where('id', $idOrKey)
            ->orWhere('key', $idOrKey)
            ->firstOrFail();
    }

    public function store(array $data): Page
    {
        return DB::transaction(function () use ($data) {
            $page = Page::create([
                'key' => $data['key'],
                'is_active' => $data['is_active'] ?? true,
                'sort_order' => $data['sort_order'] ?? 0,
            ]);

            if (! empty($data['translations'])) {
                foreach ($data['translations'] as $translation) {
                    $page->translations()->create([
                        'language_id' => $translation['language_id'],
                        'title' => $translation['title'],
                        'description' => $translation['description'] ?? null,
                        'meta_title' => $translation['meta_title'] ?? null,
                        'meta_description' => $translation['meta_description'] ?? null,
                    ]);
                }
            }

            if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
                $this->uploadImage($page, $data['image']);
            }

            if (! empty($data['items'])) {
                foreach ($data['items'] as $itemData) {
                    $item = $page->items()->create([
                        'sort_order' => $itemData['sort_order'] ?? 0,
                        'is_active' => $itemData['is_active'] ?? true,
                    ]);

                    if (! empty($itemData['translations'])) {
                        foreach ($itemData['translations'] as $itemTrans) {
                            $item->translations()->create([
                                'language_id' => $itemTrans['language_id'],
                                'title' => $itemTrans['title'],
                                'description' => $itemTrans['description'] ?? null,
                            ]);
                        }
                    }

                    if (isset($itemData['image']) && $itemData['image'] instanceof UploadedFile) {
                        $this->uploadImage($item, $itemData['image']);
                    }
                }
            }

            return $page->fresh(['translations.language', 'image', 'items.translations.language', 'items.image']);
        });
    }

    public function update(int $id, array $data): Page
    {
        return DB::transaction(function () use ($id, $data) {
            $page = Page::findOrFail($id);

            $page->update(array_filter([
                'key' => $data['key'] ?? null,
                'is_active' => isset($data['is_active']) ? filter_var($data['is_active'], FILTER_VALIDATE_BOOLEAN) : null,
                'sort_order' => $data['sort_order'] ?? null,
            ], fn ($val) => $val !== null));

            if (! empty($data['translations'])) {
                foreach ($data['translations'] as $translation) {
                    $page->translations()->updateOrCreate(
                        ['language_id' => $translation['language_id']],
                        [
                            'title' => $translation['title'],
                            'description' => $translation['description'] ?? null,
                            'meta_title' => $translation['meta_title'] ?? null,
                            'meta_description' => $translation['meta_description'] ?? null,
                        ]
                    );
                }
            }

            if (isset($data['image']) && $data['image'] instanceof UploadedFile) {
                $this->uploadImage($page, $data['image']);
            }

            if (isset($data['items'])) {
                $keepItemIds = [];
                foreach ($data['items'] as $itemData) {
                    if (! empty($itemData['id'])) {
                        $item = PageItem::where('page_id', $page->id)->findOrFail($itemData['id']);
                        $item->update([
                            'sort_order' => $itemData['sort_order'] ?? $item->sort_order,
                            'is_active' => isset($itemData['is_active']) ? filter_var($itemData['is_active'], FILTER_VALIDATE_BOOLEAN) : $item->is_active,
                        ]);
                    } else {
                        $item = $page->items()->create([
                            'sort_order' => $itemData['sort_order'] ?? 0,
                            'is_active' => $itemData['is_active'] ?? true,
                        ]);
                    }

                    $keepItemIds[] = $item->id;

                    if (! empty($itemData['translations'])) {
                        foreach ($itemData['translations'] as $itemTrans) {
                            $item->translations()->updateOrCreate(
                                ['language_id' => $itemTrans['language_id']],
                                [
                                    'title' => $itemTrans['title'],
                                    'description' => $itemTrans['description'] ?? null,
                                ]
                            );
                        }
                    }

                    if (isset($itemData['image']) && $itemData['image'] instanceof UploadedFile) {
                        $this->uploadImage($item, $itemData['image']);
                    }
                }

                // Delete items that were removed
                $page->items()->whereNotIn('id', $keepItemIds)->delete();
            }

            return $page->fresh(['translations.language', 'image', 'items.translations.language', 'items.image']);
        });
    }

    public function toggleStatus(int $id): Page
    {
        $page = Page::findOrFail($id);
        $page->update(['is_active' => ! $page->is_active]);

        return $page->fresh(['translations.language', 'image']);
    }

    public function delete(int $id): bool
    {
        $page = Page::findOrFail($id);

        return (bool) $page->delete();
    }

    protected function uploadImage(object $model, UploadedFile $file): void
    {
        if ($model->image) {
            Storage::disk('public')->delete($model->image->file_path);
            $model->image()->delete();
        }

        $path = $file->store('pages', 'public');

        $model->media()->create([
            'file_path' => $path,
            'collection_name' => 'image',
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize(),
        ]);
    }
}
