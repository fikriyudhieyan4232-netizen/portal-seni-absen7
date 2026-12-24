<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Carbon;

#[Fillable([
    'title',
    'slug',
    'description',
    'location',
    'start_date',
    'end_date',
    'poster_path',
    'is_published',
])]
class Exhibition extends Model
{
    public const STATUS_UPCOMING = 'upcoming';

    public const STATUS_ONGOING = 'ongoing';

    public const STATUS_COMPLETED = 'completed';

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
            'is_published' => 'boolean',
        ];
    }

    /**
     * Artworks displayed in this exhibition.
     */
    public function artworks(): BelongsToMany
    {
        return $this->belongsToMany(Artwork::class)->withTimestamps();
    }

    /**
     * Compute exhibition status dynamically from start_date and end_date.
     */
    protected function status(): Attribute
    {
        return Attribute::get(function (): string {
            $today = Carbon::today();
            $start = $this->start_date?->copy()->startOfDay();
            $end = $this->end_date?->copy()->startOfDay();

            if ($start && $today->lt($start)) {
                return self::STATUS_UPCOMING;
            }

            if ($end && $today->gt($end)) {
                return self::STATUS_COMPLETED;
            }

            return self::STATUS_ONGOING;
        });
    }

    /**
     * Indonesian display label for the computed exhibition status.
     */
    protected function statusLabel(): Attribute
    {
        return Attribute::get(fn (): string => match ($this->status) {
            self::STATUS_UPCOMING => 'Akan Datang',
            self::STATUS_COMPLETED => 'Selesai',
            default => 'Berlangsung',
        });
    }

    /**
     * Format the exhibition date range in readable Indonesian format.
     */
    public function formattedDateRange(): string
    {
        $start = $this->start_date?->copy()->locale('id');
        $end = $this->end_date?->copy()->locale('id');

        if (! $start || ! $end) {
            return '';
        }

        if ($start->year === $end->year && $start->month === $end->month) {
            return $start->day . '–' . $end->translatedFormat('j M Y');
        }

        return $start->translatedFormat('j M Y') . ' – ' . $end->translatedFormat('j M Y');
    }

    /**
     * Scope only published exhibitions.
     */
    public function scopePublished(Builder $query): Builder
    {
        return $query->where('is_published', true);
    }

    /**
     * Scope exhibitions that have not started yet.
     */
    public function scopeUpcoming(Builder $query): Builder
    {
        return $query->whereDate('start_date', '>', Carbon::today());
    }

    /**
     * Scope exhibitions currently running today.
     */
    public function scopeOngoing(Builder $query): Builder
    {
        $today = Carbon::today();

        return $query
            ->whereDate('start_date', '<=', $today)
            ->whereDate('end_date', '>=', $today);
    }

    /**
     * Scope exhibitions that have already ended.
     */
    public function scopeCompleted(Builder $query): Builder
    {
        return $query->whereDate('end_date', '<', Carbon::today());
    }
}
