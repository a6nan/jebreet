<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Booking extends Model
{
    protected $fillable = [
        'booking_code', 'midtrans_order_id', 'user_id', 'court_id',
        'customer_name', 'customer_phone', 'customer_email',
        'booking_date', 'start_time', 'end_time', 'duration_hours',
        'subtotal_price', 'addons', 'addons_total', 'voucher_code', 'discount_amount',
        'points_used', 'points_discount', 'points_earned', 'total_price',
        'payment_type', 'paid_amount', 'payment_status', 'payment_expires_at', 'booking_status',
        'payment_method', 'payment_proof', 'snap_token', 'duitku_reference', 'payment_url',
        'reschedule_count', 'notes',
    ];

    protected $casts = [
        'booking_date' => 'date',
        'addons' => 'array',
        'addons_total' => 'decimal:2',
        'subtotal_price' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'points_used' => 'integer',
        'points_discount' => 'decimal:2',
        'points_earned' => 'integer',
        'total_price' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'payment_expires_at' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function court(): BelongsTo
    {
        return $this->belongsTo(Court::class);
    }

    public function review(): HasOne
    {
        return $this->hasOne(Review::class);
    }

    public function getRemainingAmountAttribute(): float
    {
        return max(0, (float) $this->total_price - (float) $this->paid_amount);
    }
}
