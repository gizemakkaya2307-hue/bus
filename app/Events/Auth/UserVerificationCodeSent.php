<?php

namespace App\Events\Auth;

use App\Events\DomainEvent;
use App\Models\EmailVerificationCode;
use App\Models\User;

class UserVerificationCodeSent extends DomainEvent
{
    public function __construct(User $user, EmailVerificationCode $verificationCode)
    {
        parent::__construct(
            topic: config('kafka.topics.identity'),
            eventName: 'UserVerificationCodeSent',
            payload: [
                'user_id' => $user->id,
                'email' => $user->email,
                'expires_at' => optional($verificationCode->expires_at)?->toIso8601String(),
                'resend_count' => $verificationCode->resend_count,
            ],
            aggregateType: 'user',
            aggregateId: $user->id,
            actorUserId: $user->id,
            auditAction: 'user.verification-code.sent',
            auditMetadata: [
                'email' => $user->email,
                'resend_count' => $verificationCode->resend_count,
            ],
            ipAddress: request()?->ip(),
            userAgent: request()?->userAgent(),
        );
    }
}
