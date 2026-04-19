<?php

namespace App\Jobs;

use App\Enums\OutboxStatus;
use App\Kafka\Contracts\KafkaProducer;
use App\Models\OutboxMessage;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\DB;
use Throwable;

class PublishOutboxMessageJob implements ShouldQueue
{
    use Queueable;

    public int $tries = 5;

    public function __construct(
        public readonly int $outboxMessageId,
    ) {
        $this->onQueue('events');
    }

    public function handle(KafkaProducer $producer): void
    {
        $message = OutboxMessage::query()->find($this->outboxMessageId);

        if (!$message || $message->status === OutboxStatus::PUBLISHED) {
            return;
        }

        DB::transaction(function () use ($message, $producer): void {
            $message->refresh();

            if ($message->status === OutboxStatus::PUBLISHED) {
                return;
            }

            $message->update([
                'status' => OutboxStatus::PROCESSING,
            ]);

            $producer->publish($message);

            $message->update([
                'status' => OutboxStatus::PUBLISHED,
                'published_at' => now(),
                'last_error' => null,
            ]);
        });
    }

    public function failed(?Throwable $exception): void
    {
        $message = OutboxMessage::query()->find($this->outboxMessageId);

        if (!$message) {
            return;
        }

        $message->update([
            'status' => OutboxStatus::FAILED,
            'retry_count' => $message->retry_count + 1,
            'available_at' => now()->addMinute(),
            'last_error' => $exception?->getMessage(),
        ]);
    }
}
