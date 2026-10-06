<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Database\Eloquent\Relations\MorphOne;

class Page extends Model
{
    use HasFactory;

    protected $fillable = [
        'key',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public function translations(): HasMany
    {
        return $this->hasMany(PageTranslation::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(PageItem::class)->orderBy('sort_order', 'asc');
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

    public function getTranslationByLocale(?string $locale = null): ?PageTranslation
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

    public function getMetaTitleByLocale(?string $locale = null): ?string
    {
        $translation = $this->getTranslationByLocale($locale);

        return $translation ? $translation->meta_title : null;
    }

    public function getMetaDescriptionByLocale(?string $locale = null): ?string
    {
        $translation = $this->getTranslationByLocale($locale);

        return $translation ? $translation->meta_description : null;
    }
}
