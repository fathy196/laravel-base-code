<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class PageItem extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_id',
        'sort_order',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function page(): BelongsTo
    {
        return $this->belongsTo(Page::class);
    }

    public function translations(): HasMany
    {
        return $this->hasMany(PageItemTranslation::class);
    }

    public function media(): MorphMany
    {
        return $this->morphMany(Media::class, 'model');
    }

    public function image(): MorphOne
    {
        return $this->morphOne(Media::class, 'model')->where('collection_name', 'image');
    }

    public function getImageUrlAttribute(): ?string
    {
        return $this->image ? asset('storage/'.$this->image->file_path) : null;
    }

    public function getTranslationByLocale(?string $locale = null): ?PageItemTranslation
    {
        $locale = $locale ?: app()->getLocale();
        $language = Language::where('code', $locale)->first() ?: Language::where('code', 'en')->first();

        if (! $language) {
            return null;
        }

        return $this->translations->firstWhere('language_id', $language->id);
    }

    public function getTitleByLocale(?string $locale = null): ?string
    {
        $translation = $this->getTranslationByLocale($locale);

        return $translation ? $translation->title : null;
    }

    public function getDescriptionByLocale(?string $locale = null): ?string
    {
        $translation = $this->getTranslationByLocale($locale);

        return $translation ? $translation->description : null;
    }
}
