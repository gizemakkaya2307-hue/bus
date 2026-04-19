<?php

namespace App\Listeners;

use App\Events\DomainEvent;
use App\Jobs\PublishOutboxMessageJob;
use App\Services\Infrastructure\AuditService;
use App\Services\Infrastructure\OutboxService;
use Illuminate\Support\Facades\DB;

class StoreDomainEventInOutbox
{
    public function __construct(
        private readonly OutboxService $outboxService,
        private readonly AuditService $auditService,
    ) {
    }

    public function handle(DomainEvent $event): void
    {
        $outboxMessage = $this->outboxService->store($event);
        $this->auditService->storeFromEvent($event);

        DB::afterCommit(function () use ($outboxMessage): void {
            PublishOutboxMessageJob::dispatch($outboxMessage->id);
        });
    }
}
