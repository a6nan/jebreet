<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasManyThrough;

class SportCategory extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'icon',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function courts(): HasMany
    {
        return $this->hasMany(Court::class, 'sport_type', 'slug');
    }

    public function venues(): HasManyThrough
    {
        return $this->hasManyThrough(
            Venue::class,
            Court::class,
            'sport_type',
            'id',
            'slug',
            'venue_id'
        )->distinct();
    }
}
