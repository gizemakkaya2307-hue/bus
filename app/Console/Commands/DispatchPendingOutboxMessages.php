<?php

namespace App\Console\Commands;

use App\Enums\OutboxStatus;
use App\Jobs\PublishOutboxMessageJob;
use App\Models\OutboxMessage;
use Illuminate\Console\Command;

class DispatchPendingOutboxMessages extends Command
{
    protected $signature = 'outbox:dispatch-pending';

    protected $description = 'Bekleyen veya tekrar denenebilir outbox mesajlarını kuyruğa yollar.';

    public function handle(): int
    {
        $messages = OutboxMessage::query()
            ->whereIn('status', [OutboxStatus::PENDING, OutboxStatus::FAILED])
            ->where(function ($query): void {
                $query->whereNull('available_at')->orWhere('available_at', '<=', now());
            })
            ->limit(100)
            ->get();

        foreach ($messages as $message) {
            PublishOutboxMessageJob::dispatch($message->id);
        }

        $this->info($messages->count().' adet outbox mesajı kuyruğa gönderildi.');

        return self::SUCCESS;
    }
}
