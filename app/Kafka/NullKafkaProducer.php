<?php

namespace App\Kafka;

use App\Kafka\Contracts\KafkaProducer;
use App\Models\OutboxMessage;

class NullKafkaProducer implements KafkaProducer
{
    public function publish(OutboxMessage $message): array
    {
        return [
            'mode' => 'null',
            'topic' => $message->topic,
            'event_name' => $message->event_name,
        ];
    }
}
