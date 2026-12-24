<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable([
    'title',
    'slug',
    'artist_name',
    'category',
    'year',
    'medium',
    'description',
    'image_path',
    'is_published',
])]
class Artwork extends Model
{
    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Exhibitions where this artwork is displayed.
     */
    public function exhibitions(): BelongsToMany
    {
        return $this->belongsToMany(Exhibition::class)->withTimestamps();
    }

    /**
     * Scope only published artworks.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope artworks by category when provided.
     */
    public function scopeCategory(Builder $query, ?string $category): Builder
    {
        if (blank($category)) {
            return $query;
        }

        return $query->where('category', $category);
    }
}
