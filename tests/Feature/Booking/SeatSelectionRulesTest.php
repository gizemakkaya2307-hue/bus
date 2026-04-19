<?php

namespace Tests\Feature\Booking;

use App\Enums\BusLayoutType;
use App\Enums\PassengerGender;
use App\Models\Bus;
use App\Models\Company;
use App\Models\Trip;
use App\Services\SeatEligibilityService;
use Database\Seeders\CitySeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SeatSelectionRulesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(CitySeeder::class);
    }

    public function test_opposite_gender_adjacent_seats_from_different_bookings_blocked(): void
    {
        $company = Company::factory()->create();
        $bus = Bus::factory()->create([
            'company_id' => $company->id,
            'layout_type' => BusLayoutType::TWO_PLUS_TWO,
            'row_count' => 2,
        ]);
        app(\App\Services\SeatLayoutService::class)->syncBusSeats($bus);

        $trip = Trip::factory()->create(['bus_id' => $bus->id]);

        // Lock A1 (female, other booking)
        \App\Models\SeatLock::factory()->create([
            'trip_id' => $trip->id,
            'bus_seat_id' => $bus->busSeats->where('seat_number', 'A1')->first()->id,
            'passenger_gender' => PassengerGender::FEMALE,
        ]);

        $service = app(SeatEligibilityService::class);

        // Male try B1 adjacent
        $this->expectException(\Illuminate\Validation\ValidationException::class);
        $service->validateSeatSelection($trip, [
            ['seat_id' => $bus->busSeats->where('seat_number', 'B1')->first()->id, 'gender' => 'male'],
        ]);
    }

    public function test_same_booking_opposite_gender_adjacent_allowed(): void
    {
        $company = Company::factory()->create();
        $bus = Bus::factory()->create([
            'company_id' => $company->id,
            'layout_type' => BusLayoutType::TWO_PLUS_TWO,
            'row_count' => 2,
        ]);
        app(\App\Services\SeatLayoutService::class)->syncBusSeats($bus);

        $trip = Trip::factory()->create(['bus_id' => $bus->id]);

        $service = app(SeatEligibilityService::class);

        // Same booking male+female adjacent OK
        $service->validateSeatSelection($trip, [
            ['seat_id' => $bus->busSeats->where('seat_number', 'A1')->first()->id, 'gender' => 'female'],
            ['seat_id' => $bus->busSeats->where('seat_number', 'B1')->first()->id, 'gender' => 'male'],
        ]);

        $this->assertTrue(true);
    }

    public function test_locked_seat_selection_blocked(): void
    {
        $company = Company::factory()->create();
        $bus = Bus::factory()->create([
            'company_id' => $company->id,
            'layout_type' => BusLayoutType::TWO_PLUS_TWO,
            'row_count' => 2,
        ]);
        app(\App\Services\SeatLayoutService::class)->syncBusSeats($bus);

        $trip = Trip::factory()->create(['bus_id' => $bus->id]);

        // Lock seat
        \App\Models\SeatLock::factory()->create([
            'trip_id' => $trip->id,
            'bus_seat_id' => $bus->busSeats->first()->id,
        ]);

        $service = app(SeatEligibilityService::class);

        $this->expectException(\Illuminate\Validation\ValidationException::class);
        $service->validateSeatSelection($trip, [
            ['seat_id' => $bus->busSeats->first()->id, 'gender' => 'female'],
        ]);
    }
}

