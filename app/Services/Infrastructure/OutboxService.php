<?php

namespace App\Services\Infrastructure;

use App\Enums\OutboxStatus;
use App\Events\DomainEvent;
use App\Models\OutboxMessage;

class OutboxService
{
    public function store(DomainEvent $event): OutboxMessage
    {
        return OutboxMessage::query()->create([
            'aggregate_type' => $event->aggregateType,
            'aggregate_id' => $event->aggregateId,
            'topic' => $event->topic,
            'event_name' => $event->eventName,
            'payload' => $event->payload,
            'headers' => $event->headers,
            'status' => OutboxStatus::PENDING,
            'available_at' => now(),
        ]);
    }
}
