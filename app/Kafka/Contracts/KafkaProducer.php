<?php

namespace App\Kafka\Contracts;

use App\Models\OutboxMessage;

interface KafkaProducer
{
    /**
     * @return array<string, mixed>
     */
    public function publish(OutboxMessage $message): array;
}
