<?php

namespace App\Events\Auth;

use App\Events\DomainEvent;
use App\Models\User;

class UserRegisteredPending extends DomainEvent
{
    public function __construct(User $user)
    {
        parent::__construct(
            topic: config('kafka.topics.identity'),
            eventName: 'UserRegisteredPending',
            payload: [
                'user_id' => $user->id,
                'email' => $user->email,
                'status' => $user->status->value,
            ],
            aggregateType: 'user',
            aggregateId: $user->id,
            actorUserId: $user->id,
            auditAction: 'user.registered.pending',
            auditMetadata: [
                'email' => $user->email,
            ],
            ipAddress: request()?->ip(),
            userAgent: request()?->userAgent(),
        );
    }
}
