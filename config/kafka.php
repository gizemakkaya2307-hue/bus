<?php

return [
    'enabled' => (bool) env('KAFKA_ENABLED', false),
    'rest_proxy_url' => env('KAFKA_REST_PROXY_URL', 'http://127.0.0.1:8082'),
    'http_timeout' => (int) env('KAFKA_HTTP_TIMEOUT', 5),
    'brokers' => env('KAFKA_BROKERS', '127.0.0.1:9092'),
    'client_id' => env('KAFKA_CLIENT_ID', 'otobus360-app'),
    'consumer_group' => env('KAFKA_CONSUMER_GROUP', 'otobus360-group'),
    'topics' => [
        'identity' => env('KAFKA_TOPIC_IDENTITY', 'identity-events'),
        'search' => env('KAFKA_TOPIC_SEARCH', 'search-events'),
        'booking' => env('KAFKA_TOPIC_BOOKING', 'booking-events'),
        'payment' => env('KAFKA_TOPIC_PAYMENT', 'payment-events'),
        'ticket' => env('KAFKA_TOPIC_TICKET', 'ticket-events'),
        'notification' => env('KAFKA_TOPIC_NOTIFICATION', 'notification-events'),
'audit' => env('KAFKA_TOPIC_AUDIT', 'audit-events'),
        'seat' => env('KAFKA_TOPIC_SEAT', 'seat-events'),
        'auth' => env('KAFKA_TOPIC_AUTH', 'auth-events'),
    ],
];

