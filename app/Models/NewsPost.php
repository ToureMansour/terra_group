<?php

namespace App\Models;

use App\Models\Concerns\HasBilingualContent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class NewsPost extends Model
{
    use HasBilingualContent;

    protected $fillable = [
        'news_category_id', 'title_fr', 'title_en', 'slug_fr', 'slug_en',
        'excerpt_fr', 'excerpt_en', 'content_fr', 'content_en', 'image',
        'author_name', 'status', 'published_at',
    ];

    protected function casts(): array
    {
        return ['published_at' => 'datetime'];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(NewsCategory::class, 'news_category_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at');
    }

    public function getRouteKeyName(): string
    {
        return 'id';
    }

    public function currentSlug(): string
    {
        return (string) ($this->localized('slug') ?? $this->slug_fr);
    }
}
