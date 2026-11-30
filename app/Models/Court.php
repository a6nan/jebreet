<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Court extends Model
{
    protected $fillable = [
        'venue_id', 'name', 'sport_type', 'surface_type', 'price_per_hour', 'weekend_price_per_hour', 'capacity', 'is_active', 'image',
    ];

    protected $casts = [
        'price_per_hour' => 'decimal:2',
        'weekend_price_per_hour' => 'decimal:2',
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

    public function priceForDate(string $date): float
    {
        $isWeekend = Carbon::parse($date)->isWeekend();
        if ($isWeekend && ! is_null($this->weekend_price_per_hour)) {
            return (float) $this->weekend_price_per_hour;
        }

        return (float) $this->price_per_hour;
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
