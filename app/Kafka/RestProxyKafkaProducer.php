<?php

namespace App\Kafka;

use App\Kafka\Contracts\KafkaProducer;
use App\Models\OutboxMessage;
use Illuminate\Http\Client\Factory as HttpFactory;
use RuntimeException;

class RestProxyKafkaProducer implements KafkaProducer
{
    public function __construct(
        private readonly HttpFactory $http,
    ) {
    }

    public function publish(OutboxMessage $message): array
    {
        $baseUrl = rtrim((string) config('kafka.rest_proxy_url'), '/');

        $response = $this->http
            ->timeout((int) config('kafka.http_timeout', 5))
            ->withHeaders([
                'Accept' => 'application/vnd.kafka.v2+json',
                'Content-Type' => 'application/vnd.kafka.json.v2+json',
            ])
            ->post("{$baseUrl}/topics/{$message->topic}", [
                'records' => [[
                    'key' => [
                        'aggregate_type' => $message->aggregate_type,
                        'aggregate_id' => $message->aggregate_id,
                    ],
                    'value' => [
                        'event_name' => $message->event_name,
                        'payload' => $message->payload,
                        'headers' => $message->headers,
                        'occurred_at' => optional($message->created_at)?->toIso8601String(),
                    ],
                ]],
            ]);

        if (!$response->successful()) {
            throw new RuntimeException('Kafka REST Proxy yayın hatası: '.$response->body());
        }

        return $response->json() ?: [
            'status' => $response->status(),
        ];
    }
}
