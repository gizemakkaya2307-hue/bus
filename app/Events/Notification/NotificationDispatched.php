<?php

namespace App\Events\Notification;

use App\Events\DomainEvent;
use App\Models\NotificationLog;

class NotificationDispatched extends DomainEvent
{
    public function __construct(NotificationLog $notificationLog)
    {
        parent::__construct(
            topic: config('kafka.topics.notification'),
            eventName: 'NotificationDispatched',
            payload: [
                'notification_log_id' => $notificationLog->id,
                'user_id' => $notificationLog->user_id,
                'channel' => $notificationLog->channel,
                'template' => $notificationLog->template,
                'recipient' => $notificationLog->recipient,
                'status' => $notificationLog->status->value,
            ],
            aggregateType: 'notification',
            aggregateId: $notificationLog->id,
            actorUserId: $notificationLog->user_id,
            auditAction: 'notification.dispatched',
            auditMetadata: [
                'channel' => $notificationLog->channel,
                'template' => $notificationLog->template,
                'status' => $notificationLog->status->value,
            ],
        );
    }
}
