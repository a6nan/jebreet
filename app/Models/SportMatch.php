<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SportMatch extends Model
{
    protected $table = 'matches';

    protected $fillable = [
        'creator_id', 'booking_id', 'venue_id', 'sport_type', 'title',
        'match_type', 'skill_level', 'match_date',
        'start_time', 'end_time', 'max_players',
        'cost_per_person', 'status', 'description',
    ];

    protected $casts = [
        'match_date' => 'date',
        'cost_per_person' => 'decimal:2',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'creator_id');
    }

    public function venue(): BelongsTo
    {
        return $this->belongsTo(Venue::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function participants(): HasMany
    {
        return $this->hasMany(MatchParticipant::class, 'match_id');
    }
}
