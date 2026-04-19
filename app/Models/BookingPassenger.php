<?php

namespace App\Models;

use App\Enums\PassengerGender;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class BookingPassenger extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'bus_seat_id',
        'first_name',
        'last_name',
        'identity_number',
        'phone',
        'email',
        'gender',
        'seat_number',
        'fare_amount',
    ];

    protected function casts(): array
    {
        return [
            'gender' => PassengerGender::class,
            'fare_amount' => 'decimal:2',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function busSeat(): BelongsTo
    {
        return $this->belongsTo(BusSeat::class);
    }

    public function ticket(): HasOne
    {
        return $this->hasOne(Ticket::class);
    }

    public function getFullNameAttribute(): string
    {
        return trim("{$this->first_name} {$this->last_name}");
    }
}
