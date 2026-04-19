<?php

namespace App\Models;

use App\Enums\TicketStatus;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Ticket extends Model
{
    use HasFactory;

    protected $fillable = [
        'booking_id',
        'booking_passenger_id',
        'trip_id',
        'bus_seat_id',
        'pnr',
        'ticket_number',
        'status',
        'qr_payload',
        'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'status' => TicketStatus::class,
            'cancelled_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function passenger(): BelongsTo
    {
        return $this->belongsTo(BookingPassenger::class, 'booking_passenger_id');
    }

    public function trip(): BelongsTo
    {
        return $this->belongsTo(Trip::class);
    }

    public function busSeat(): BelongsTo
    {
        return $this->belongsTo(BusSeat::class);
    }
}
