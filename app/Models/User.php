<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'email_verified_at', 'password', 'role', 'is_active', 'points', 'google_id', 'avatar', 'phone', 'otp_code', 'otp_expires_at'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'otp_expires_at' => 'datetime',
            'is_active' => 'boolean',
            'points' => 'integer',
        ];
    }

    public function getBadgeAttribute(): string
    {
        $bookingCount = $this->bookings()
            ->whereIn('booking_status', ['confirmed', 'completed'])
            ->count();

        if ($bookingCount >= 10 || ($this->points ?? 0) >= 500) {
            return 'MVP Legend';
        }

        if ($bookingCount >= 3 || ($this->points ?? 0) >= 100) {
            return 'Regular Player';
        }

        return 'Rookie';
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function reviews(): HasMany
    {
        return $this->hasMany(Review::class);
    }
}
