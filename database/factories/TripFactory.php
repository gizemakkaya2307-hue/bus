<?php

namespace Database\Factories;

use App\Models\Bus;
use App\Models\City;
use App\Models\Company;
use App\Models\Trip;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Trip>
 */
class TripFactory extends Factory
{
    protected $model = Trip::class;

    public function definition(): array
    {
        $departure = fake()->dateTimeBetween('+1 day', '+10 days');
        $duration = fake()->numberBetween(120, 720);
        $origin = City::factory()->create();
        $destination = City::factory()->create();
        $company = Company::factory()->create();
        $bus = Bus::factory()->create(['company_id' => $company->id]);

        return [
            'company_id' => $company->id,
            'bus_id' => $bus->id,
            'origin_city_id' => $origin->id,
            'destination_city_id' => $destination->id,
            'departure_at' => $departure,
            'arrival_at' => (clone $departure)->modify("+{$duration} minutes"),
            'duration_minutes' => $duration,
            'price' => fake()->randomFloat(2, 200, 1600),
            'status' => 'active',
            'boarding_point' => fake()->streetName().' Otogar',
            'dropping_point' => fake()->streetName().' Otogar',
        ];
    }
}
