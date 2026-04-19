<?php

namespace App\Events\Booking;

use App\Events\DomainEvent;
use App\Models\Booking;

class SeatHoldExpired extends DomainEvent
{
    public function __construct(Booking $booking)
    {
        parent::__construct(
            topic: config('kafka.topics.booking'),
            eventName: 'SeatHoldExpired',
            payload: [
                'booking_id' => $booking->id,
                'pnr' => $booking->pnr,
                'trip_id' => $booking->trip_id,
            ],
            aggregateType: 'booking',
            aggregateId: $booking->id,
            actorUserId: $booking->user_id,
            auditAction: 'booking.seat-hold.expired',
            auditMetadata: [
                'pnr' => $booking->pnr,
            ],
        );
    }
}
