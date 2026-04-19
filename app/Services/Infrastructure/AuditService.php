<?php

namespace App\Services\Infrastructure;

use App\Events\DomainEvent;
use App\Models\AuditLog;

class AuditService
{
    public function storeFromEvent(DomainEvent $event): ?AuditLog
    {
        if (!$event->shouldAudit()) {
            return null;
        }

        return AuditLog::query()->create([
            'actor_user_id' => $event->actorUserId,
            'action' => $event->auditAction,
            'subject_type' => $event->aggregateType,
            'subject_id' => $event->aggregateId,
            'metadata' => $event->auditMetadata,
            'ip_address' => $event->ipAddress,
            'user_agent' => $event->userAgent,
        ]);
    }
}
