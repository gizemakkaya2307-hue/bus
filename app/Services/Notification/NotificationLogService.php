<?php

namespace App\Services\Notification;

use App\Enums\NotificationStatus;
use App\Models\NotificationLog;
use App\Models\User;

class NotificationLogService
{
    /**
     * @param  array<string, mixed>  $meta
     */
    public function queue(User $user, string $template, string $recipient, array $meta = []): NotificationLog
    {
        return NotificationLog::query()->create([
            'user_id' => $user->id,
            'channel' => 'mail',
            'template' => $template,
            'recipient' => $recipient,
            'status' => NotificationStatus::QUEUED,
            'meta' => $meta,
        ]);
    }
}
