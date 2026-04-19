<?php

namespace App\Providers;

use App\Kafka\Contracts\KafkaProducer;
use App\Kafka\NullKafkaProducer;
use App\Kafka\RestProxyKafkaProducer;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Carbon;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->bind(KafkaProducer::class, function ($app) {
            if (config('kafka.enabled')) {
                return $app->make(RestProxyKafkaProducer::class);
            }

            return $app->make(NullKafkaProducer::class);
        });
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Carbon::setLocale('tr');
        Paginator::useTailwind();
    }
}
