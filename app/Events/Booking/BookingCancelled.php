<?php

namespace App\Events\Booking;

use App\Events\DomainEvent;
use App\Models\Booking;

class BookingCancelled extends DomainEvent
{
    public function __construct(Booking $booking, ?int $actorUserId = null)
    {
        parent::__construct(
            topic: config('kafka.topics.booking'),
            eventName: 'BookingCancelled',
            payload: [
                'booking_id' => $booking->id,
                'pnr' => $booking->pnr,
                'cancel_reason' => $booking->cancel_reason,
            ],
            aggregateType: 'booking',
            aggregateId: $booking->id,
            actorUserId: $actorUserId ?? $booking->user_id,
            auditAction: 'booking.cancelled',
            auditMetadata: [
                'pnr' => $booking->pnr,
                'cancel_reason' => $booking->cancel_reason,
            ],
        );
    }
}
