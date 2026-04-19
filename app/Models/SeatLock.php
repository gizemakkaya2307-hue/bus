<?php

namespace App\Models;

use App\Enums\PassengerGender;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SeatLock extends Model
{
    use HasFactory;

    protected $table = 'seat_locks';

    protected $fillable = [
        'trip_id',
        'bus_seat_id',
        'booking_id',
        'passenger_gender',
        'expires_at',
    ];

    protected function casts(): array
    {
        return [
            'passenger_gender' => PassengerGender::class,
            'expires_at' => 'datetime',
        ];
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function busSeat(): BelongsTo
    {
        return $this->belongsTo(BusSeat::class);
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function isExpired(): bool
    {
        return $this->expires_at !== null && $this->expires_at->isPast();
    }
}
