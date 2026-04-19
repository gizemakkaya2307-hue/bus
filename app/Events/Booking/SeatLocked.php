<?php

namespace App\Events\Booking;

use App\Events\DomainEvent;
use App\Models\Booking;

class SeatLocked implements DomainEvent
{
    public function __construct(
        public readonly Booking $booking,
        public readonly array $seatIds,
    ) {
    }

    public function aggregateType(): string
    {
        return 'booking';
    }

    public function aggregateId(): string
    {
        return $this->booking->id;
    }

    public function eventName(): string
    {
        return 'seat_locked';
    }

    public function topic(): string
    {
        return config('kafka.topics.seat');
    }

    public function payload(): array
    {
        return [
            'booking_id' => $this->aggregateId(),
            'trip_id' => $this->booking->trip_id,
            'seat_ids' => $this->seatIds,
            'user_id' => $this->booking->user_id,
            'total_hold_time_minutes' => 10,
        ];
    }

    public function headers(): array
    {
        return [
            'correlation_id' => $this->booking->id,
            'tenant_id' => 'otobus360',
        ];
    }
}

