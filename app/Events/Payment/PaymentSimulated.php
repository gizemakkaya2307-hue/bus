<?php

namespace App\Events\Payment;

use App\Events\DomainEvent;
use App\Models\Booking;

class PaymentSimulated extends DomainEvent
{
    public function __construct(Booking $booking)
    {
        parent::__construct(
            topic: config('kafka.topics.payment'),
            eventName: 'PaymentSimulated',
            payload: [
                'booking_id' => $booking->id,
                'pnr' => $booking->pnr,
                'amount' => (float) $booking->total_amount,
                'provider' => 'demo',
            ],
            aggregateType: 'payment',
            aggregateId: $booking->id,
            actorUserId: $booking->user_id,
            auditAction: 'payment.simulated',
            auditMetadata: [
                'pnr' => $booking->pnr,
                'amount' => (float) $booking->total_amount,
            ],
        );
    }
}
