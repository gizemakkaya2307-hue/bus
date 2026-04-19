<?php

namespace App\Events\Booking;

use App\Events\DomainEvent;
use App\Models\Booking;

class BookingConfirmed extends DomainEvent
{
    public function __construct(Booking $booking)
    {
        parent::__construct(
            topic: config('kafka.topics.booking'),
            eventName: 'BookingConfirmed',
            payload: [
                'booking_id' => $booking->id,
                'pnr' => $booking->pnr,
                'trip_id' => $booking->trip_id,
                'total_amount' => (float) $booking->total_amount,
            ],
            aggregateType: 'booking',
            aggregateId: $booking->id,
            actorUserId: $booking->user_id,
            auditAction: 'booking.confirmed',
            auditMetadata: [
                'pnr' => $booking->pnr,
                'total_amount' => (float) $booking->total_amount,
            ],
        );
    }
}
