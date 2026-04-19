<?php

namespace App\Events\Auth;

use App\Events\DomainEvent;
use App\Models\User;

class UserActivated extends DomainEvent
{
    public function __construct(User $user)
    {
        parent::__construct(
            topic: config('kafka.topics.identity'),
            eventName: 'UserActivated',
            payload: [
                'user_id' => $user->id,
                'email' => $user->email,
                'activated_at' => optional($user->activation_completed_at)?->toIso8601String(),
            ],
            aggregateType: 'user',
            aggregateId: $user->id,
            actorUserId: $user->id,
            auditAction: 'user.activated',
            auditMetadata: [
                'email' => $user->email,
            ],
            ipAddress: request()?->ip(),
            userAgent: request()?->userAgent(),
        );
    }
}
