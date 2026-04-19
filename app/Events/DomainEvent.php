<?php

namespace App\Events;

abstract class DomainEvent
{
    public function __construct(
        public readonly string $topic,
        public readonly string $eventName,
        public readonly array $payload,
        public readonly string $aggregateType,
        public readonly string|int|null $aggregateId = null,
        public readonly ?int $actorUserId = null,
        public readonly ?string $auditAction = null,
        public readonly array $auditMetadata = [],
        public readonly array $headers = [],
        public readonly ?string $ipAddress = null,
        public readonly ?string $userAgent = null,
    ) {
    }

    public function shouldAudit(): bool
    {
        return $this->auditAction !== null;
    }
}
