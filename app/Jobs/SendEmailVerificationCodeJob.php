<?php

namespace App\Jobs;

use App\Enums\NotificationStatus;
use App\Events\Notification\NotificationDispatched;
use App\Mail\EmailVerificationCodeMail;
use App\Models\User;
use App\Services\Notification\NotificationLogService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Mail;

class SendEmailVerificationCodeJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public function __construct(
        public readonly int $userId,
        public readonly string $code,
        public readonly string $expiresAt,
    ) {
        $this->onQueue('notifications');
    }

    public function handle(NotificationLogService $notificationLogService): void
    {
        $user = User::query()->findOrFail($this->userId);

        $notificationLog = $notificationLogService->queue(
            $user,
            'email_verification_code',
            $user->email,
            [
                'expires_at' => $this->expiresAt,
            ],
        );

        Mail::to($user->email)->send(new EmailVerificationCodeMail(
            userName: $user->name,
            code: $this->code,
            expiresAt: $this->expiresAt,
        ));

        $notificationLog->update([
            'status' => NotificationStatus::SENT,
            'provider_reference' => 'mail:'.$user->email,
            'meta' => array_merge($notificationLog->meta ?? [], [
                'sent_at' => now()->toIso8601String(),
            ]),
        ]);

        event(new NotificationDispatched($notificationLog->fresh()));
    }
}
