<?php

namespace App\Events\Auth;

use App\Events\DomainEvent;
use App\Models\User;

class EmailVerifiedSuccessfully implements DomainEvent
{
    public function __construct(
        public readonly User $user,
    ) {
    }

    public function aggregateType(): string
    {
        return 'user';
    }

    public function aggregateId(): string
    {
        return $this->user->id;
    }

    public function eventName(): string
    {
        return 'email_verified_successfully';
    }

    public function topic(): string
    {
        return config('kafka.topics.auth');
    }

    public function payload(): array
    {
        return [
            'user_id' => $this->user->id,
            'email' => $this->user->email,
            'verified_at' => $this->user->email_verified_at?->toIso8601String(),
        ];
    }

    public function headers(): array
    {
        return [
            'correlation_id' => $this->user->id,
            'user_id' => $this->user->id,
        ];
    }
}

