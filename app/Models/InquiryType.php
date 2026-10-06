<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class InquiryType extends Model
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
        return $this->hasMany(InquiryTypeTranslation::class);
    }

    public function contactMessages(): HasMany
    {
        return $this->hasMany(ContactMessage::class);
    }

    public function getNameByLocale(?string $locale = null): ?string
    {
        $locale = $locale ?: app()->getLocale();
        $language = Language::where('code', $locale)->first() ?: Language::where('code', 'en')->first();

        if (! $language) {
            return null;
        }

        $translation = $this->translations->firstWhere('language_id', $language->id);

        return $translation ? $translation->name : null;
    }
}
