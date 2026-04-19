<?php

namespace Tests\Feature;

use App\Models\OutboxMessage;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsTripContext;
use Tests\TestCase;

class OutboxEventTest extends TestCase
{
    use BuildsTripContext;
    use RefreshDatabase;

    public function test_trip_search_writes_event_to_outbox(): void
    {
        ['origin' => $origin, 'destination' => $destination] = $this->createTripContext();
        $user = User::factory()->create();

        $this->actingAs($user)->get(route('trips.index', [
            'origin_city_id' => $origin->id,
            'destination_city_id' => $destination->id,
            'travel_date' => now()->addDays(2)->toDateString(),
            'passenger_count' => 1,
        ]))->assertOk();

        $this->assertDatabaseHas('outbox_messages', [
            'event_name' => 'TripSearchPerformed',
            'aggregate_type' => 'trip_search',
        ]);
    }
}
