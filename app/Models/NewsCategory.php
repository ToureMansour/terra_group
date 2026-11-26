<?php

namespace App\Models;

use App\Models\Concerns\HasBilingualContent;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class NewsCategory extends Model
{
    use HasBilingualContent;

    protected $fillable = ['name_fr', 'name_en', 'slug', 'is_active'];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }

    public function posts(): HasMany
    {
        return $this->hasMany(NewsPost::class)->orderByDesc('published_at');
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('name_fr');
    }
}
