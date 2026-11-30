<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOneThrough;

class CourtBlock extends Model
{
    protected $fillable = [
        'court_id',
        'block_date',
        'start_time',
        'end_time',
        'reason',
    ];

    protected $casts = [
        'block_date' => 'date',
    ];

    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }

    public function venue(): HasOneThrough
    {
        return $this->hasOneThrough(
            Venue::class,
            Court::class,
            'id',
            'id',
            'court_id',
            'venue_id'
        );
    }
}
