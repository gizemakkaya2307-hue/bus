<?php

namespace App\Events\Auth;

use App\Events\DomainEvent;
use App\Models\EmailVerificationCode;
use App\Models\User;

class EmailVerificationCodeSent implements DomainEvent
{
    public function __construct(
        public readonly User $user,
        public readonly EmailVerificationCode $code,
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
        return 'email_verification_code_sent';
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
            'code_id' => $this->code->id,
            'resend_count' => $this->code->resend_count,
            'expires_at' => $this->code->expires_at?->toIso8601String(),
        ];
    }

    public function headers(): array
    {
        return [
            'correlation_id' => $this->code->id,
            'user_id' => $this->user->id,
        ];
    }
}

