<?php

namespace Tests\Feature;

use App\Enums\BusLayoutType;
use App\Models\RecentSearch;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsTripContext;
use Tests\TestCase;

class TripSearchTest extends TestCase
{
    use BuildsTripContext;
    use RefreshDatabase;

    public function test_authenticated_user_can_search_sort_results_and_store_recent_search(): void
    {
        ['origin' => $origin, 'destination' => $destination] = $this->createTripContext(
            BusLayoutType::TWO_PLUS_ONE,
            ['departure_at' => now()->addDays(3)->setTime(8, 0), 'price' => 350],
        );

        ['trip' => $expensiveTrip] = $this->createTripContext(
            BusLayoutType::TWO_PLUS_TWO,
            [
                'origin_city_id' => $origin->id,
                'destination_city_id' => $destination->id,
                'departure_at' => now()->addDays(3)->setTime(10, 30),
                'price' => 540,
            ],
        );

        $user = User::factory()->create();
        $travelDate = now()->addDays(3)->toDateString();

        $response = $this->actingAs($user)->get(route('trips.index', [
            'origin_city_id' => $origin->id,
            'destination_city_id' => $destination->id,
            'travel_date' => $travelDate,
            'passenger_count' => 1,
            'sort' => 'cheapest',
        ]));

        $response->assertOk();

        $trips = $response->viewData('trips')->getCollection()->values();
        $recentSearch = RecentSearch::query()->first();

        $this->assertCount(2, $trips);
        $this->assertLessThan($expensiveTrip->price, $trips->first()->price);
        $this->assertNotNull($recentSearch);
        $this->assertSame($user->id, $recentSearch->user_id);
        $this->assertSame($origin->id, $recentSearch->origin_city_id);
        $this->assertSame($destination->id, $recentSearch->destination_city_id);
        $this->assertSame($travelDate, $recentSearch->travel_date->toDateString());
        $this->assertSame(1, $recentSearch->passenger_count);
    }

    public function test_search_can_filter_by_layout_and_time_range(): void
    {
        ['origin' => $origin, 'destination' => $destination] = $this->createTripContext(
            BusLayoutType::TWO_PLUS_ONE,
            ['departure_at' => now()->addDays(4)->setTime(8, 0)],
        );

        ['trip' => $matchingTrip] = $this->createTripContext(
            BusLayoutType::TWO_PLUS_TWO,
            [
                'origin_city_id' => $origin->id,
                'destination_city_id' => $destination->id,
                'departure_at' => now()->addDays(4)->setTime(14, 0),
            ],
        );

        $response = $this->get(route('trips.index', [
            'origin_city_id' => $origin->id,
            'destination_city_id' => $destination->id,
            'travel_date' => now()->addDays(4)->toDateString(),
            'passenger_count' => 1,
            'layout_types' => ['2+2'],
            'time_range' => '13:00-16:00',
        ]));

        $response->assertOk();

        $trips = $response->viewData('trips')->getCollection()->values();

        $this->assertCount(1, $trips);
        $this->assertTrue($trips->first()->is($matchingTrip));
        $this->assertSame(0, RecentSearch::count());
    }
}
