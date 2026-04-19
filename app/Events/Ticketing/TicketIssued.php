<?php

namespace App\Events\Ticketing;

use App\Events\DomainEvent;
use App\Models\Booking;

class TicketIssued extends DomainEvent
{
    public function __construct(Booking $booking)
    {
        parent::__construct(
            topic: config('kafka.topics.ticket'),
            eventName: 'TicketIssued',
            payload: [
                'booking_id' => $booking->id,
                'pnr' => $booking->pnr,
                'ticket_numbers' => $booking->tickets->pluck('ticket_number')->values()->all(),
            ],
            aggregateType: 'ticket',
            aggregateId: $booking->id,
            actorUserId: $booking->user_id,
            auditAction: 'ticket.issued',
            auditMetadata: [
                'pnr' => $booking->pnr,
                'ticket_count' => $booking->tickets->count(),
            ],
        );
    }
}
