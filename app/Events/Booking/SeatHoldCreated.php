<?php

namespace App\Events\Booking;

use App\Events\DomainEvent;
use App\Models\Booking;

class SeatHoldCreated extends DomainEvent
{
    public function __construct(Booking $booking)
    {
        parent::__construct(
            topic: config('kafka.topics.booking'),
            eventName: 'SeatHoldCreated',
            payload: [
                'booking_id' => $booking->id,
                'pnr' => $booking->pnr,
                'trip_id' => $booking->trip_id,
                'seat_ids' => $booking->seatLocks->pluck('bus_seat_id')->values()->all(),
                'hold_expires_at' => optional($booking->hold_expires_at)?->toIso8601String(),
            ],
            aggregateType: 'booking',
            aggregateId: $booking->id,
            actorUserId: $booking->user_id,
            auditAction: 'booking.seat-hold.created',
            auditMetadata: [
                'pnr' => $booking->pnr,
                'trip_id' => $booking->trip_id,
            ],
            ipAddress: request()?->ip(),
            userAgent: request()?->userAgent(),
        );
    }
}
