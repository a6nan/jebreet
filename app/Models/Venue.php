<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Venue extends Model
{
    protected $fillable = [
        'name', 'slug', 'city', 'address', 'maps_url',
        'open_time', 'close_time', 'facilities', 'description',
        'reschedule_policy', 'cancellation_policy',
        'allow_reschedule', 'reschedule_deadline_hours', 'allow_cancellation',
        'image', 'gallery', 'is_active',
    ];

    protected $casts = [
        'facilities' => 'array',
        'gallery' => 'array',
        'allow_reschedule' => 'boolean',
        'allow_cancellation' => 'boolean',
        'is_active' => 'boolean',
    ];

    public function courts(): HasMany
    {
        return $this->hasMany(Court::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }

    public function visibleReviews(): HasMany
    {
        return $this->hasMany(Review::class)->where('is_visible', true);
    }

    public function getAverageRatingAttribute(): float
    {
        return round((float) $this->visibleReviews()->avg('rating'), 1);
    }

    public function getStartingPriceAttribute(): float
    {
        return (float) ($this->courts()->where('is_active', true)->min('price_per_hour') ?? 0);
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return 'https://images.unsplash.com/photo-1574629810360-7efbbe195018?auto=format&fit=crop&w=800&q=80';
        }

        return str_starts_with($this->image, 'http')
            ? $this->image
            : asset('storage/'.$this->image);
    }

    public function getGalleryUrlsAttribute(): array
    {
        return collect($this->gallery ?? [])
            ->filter()
            ->map(fn (string $path) => str_starts_with($path, 'http') ? $path : asset('storage/'.$path))
            ->values()
            ->all();
    }
}
