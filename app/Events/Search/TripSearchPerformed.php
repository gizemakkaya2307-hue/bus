<?php

namespace App\Events\Search;

use App\Events\DomainEvent;
use App\Models\User;

class TripSearchPerformed extends DomainEvent
{
    public function __construct(array $filters, int $resultCount, ?User $user = null)
    {
        parent::__construct(
            topic: config('kafka.topics.search'),
            eventName: 'TripSearchPerformed',
            payload: [
                'user_id' => $user?->id,
                'filters' => $filters,
                'result_count' => $resultCount,
            ],
            aggregateType: 'trip_search',
            aggregateId: $user?->id,
            actorUserId: $user?->id,
            auditAction: 'search.trip.performed',
            auditMetadata: [
                'filters' => $filters,
                'result_count' => $resultCount,
            ],
            ipAddress: request()?->ip(),
            userAgent: request()?->userAgent(),
        );
    }
}
