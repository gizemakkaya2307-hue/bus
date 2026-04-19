<?php

namespace App\Events\Booking;

use App\Events\DomainEvent;
use App\Models\Booking;

class BookingPassengersCaptured extends DomainEvent
{
    public function __construct(Booking $booking)
    {
        parent::__construct(
            topic: config('kafka.topics.booking'),
            eventName: 'BookingPassengersCaptured',
            payload: [
                'booking_id' => $booking->id,
                'pnr' => $booking->pnr,
                'passenger_count' => $booking->passengers->count(),
            ],
            aggregateType: 'booking',
            aggregateId: $booking->id,
            actorUserId: $booking->user_id,
            auditAction: 'booking.passengers.captured',
            auditMetadata: [
                'pnr' => $booking->pnr,
                'passenger_count' => $booking->passengers->count(),
            ],
        );
    }
}
