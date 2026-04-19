<?php

namespace App\Console\Commands;

use App\Kafka\RestProxyKafkaProducer;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

class KafkaConsumeCommand extends Command
{
    protected $signature = 'kafka:consume {topic} {--group=otobus360-group : Consumer group}';
    protected $description = 'Consume from Kafka topic (REST proxy demo)';

    public function handle()
    {
        $topic = $this->argument('topic');
        $group = $this->option('group');
        $baseUrl = config('kafka.rest_proxy_url');

        $this->info("Consuming from {$topic}... Ctrl+C to stop");

        while (true) {
            try {
                $response = Http::timeout(30)
                    ->get("{$baseUrl}/consumers/{$group}/instances/otobus360-consumer/records?timeout=10000&max_records=10", [
                        'topic' => $topic,
                    ]);

                if ($response->successful() && $response['records']) {
                    foreach ($response['records'][$topic] as $record) {
                        $this->line("Event: {$record['value']['event_name']} | Aggregate: {$record['value']['payload']['aggregate_id'] ?? 'N/A'}");

                        // Process logic here
                        // e.g. if seat-events → notify admin
                        // notification-events → send SMS/push
                    }

                    // Commit (REST proxy stateless)
                    Http::post("{$baseUrl}/consumers/{$group}/instances/otobus360-consumer/offsets", [
                        'topic' => $topic,
                        'partition' => 0, // Simplify
                        'offset' => $response['next_offset'] ?? 0,
                    ]);
                }
            } catch (\Throwable $e) {
                $this->error("Error: " . $e->getMessage());
                sleep(5);
            }

            sleep(1);
        }
    }
}

