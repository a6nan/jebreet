<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Court extends Model
{
    protected $fillable = [
        'venue_id', 'name', 'sport_type', 'surface_type', 'price_per_hour', 'weekend_price_per_hour',
        'happy_hour_discount_percent', 'peak_hour_surcharge_percent', 'capacity', 'is_active', 'image',
    ];

    protected $casts = [
        'price_per_hour' => 'decimal:2',
        'weekend_price_per_hour' => 'decimal:2',
        'happy_hour_discount_percent' => 'integer',
        'peak_hour_surcharge_percent' => 'integer',
        'is_active' => 'boolean',
    ];

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function blocks(): HasMany
    {
        return $this->hasMany(CourtBlock::class);
    }

    public function sportCategory(): BelongsTo
    {
        return $this->belongsTo(SportCategory::class, 'sport_type', 'slug');
    }

    public function priceForDate(string $date): float
    {
        $isWeekend = Carbon::parse($date)->isWeekend();
        if ($isWeekend && ! is_null($this->weekend_price_per_hour)) {
            return (float) $this->weekend_price_per_hour;
        }

        return (float) $this->price_per_hour;
    }

    public function priceForDateAndHour(string $date, int $hour): float
    {
        $basePrice = $this->priceForDate($date);

        if ($hour >= 8 && $hour < 14 && $this->happy_hour_discount_percent > 0) {
            return round($basePrice * (1 - ($this->happy_hour_discount_percent / 100)), 2);
        }

        if ($hour >= 18 && $hour < 22 && $this->peak_hour_surcharge_percent > 0) {
            return round($basePrice * (1 + ($this->peak_hour_surcharge_percent / 100)), 2);
        }

        return $basePrice;
    }

    public function pricingLabelForHour(int $hour): ?string
    {
        if ($hour >= 8 && $hour < 14 && $this->happy_hour_discount_percent > 0) {
            return 'Happy Hour';
        }

        if ($hour >= 18 && $hour < 22 && $this->peak_hour_surcharge_percent > 0) {
            return 'Peak Hour';
        }

        return null;
    }

    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return 'https://images.unsplash.com/photo-1526232761682-d26e03ac148e?auto=format&fit=crop&w=800&q=80';
        }

        return str_starts_with($this->image, 'http')
            ? $this->image
            : asset('storage/'.$this->image);
    }
}
