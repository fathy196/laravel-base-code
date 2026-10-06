<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PageItemTranslation extends Model
{
    use HasFactory;

    protected $fillable = [
        'page_item_id',
        'language_id',
        'title',
        'description',
    ];

    public function pageItem(): BelongsTo
    {
        return $this->belongsTo(PageItem::class);
    }

    public function language(): BelongsTo
    {
        return $this->belongsTo(Language::class);
    }
}
