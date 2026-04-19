<?php

namespace Tests\Feature;

use App\Enums\BusLayoutType;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsTripContext;
use Tests\TestCase;

class PnrLookupTest extends TestCase
{
    use BuildsTripContext;
    use RefreshDatabase;

    public function test_guest_can_find_booking_with_pnr_and_contact_information(): void
    {
        ['trip' => $trip] = $this->createTripContext(BusLayoutType::TWO_PLUS_TWO);
        $user = User::factory()->create();
        $booking = $this->createConfirmedBooking($user, $trip, [1 => 'female']);

        $response = $this->post(route('pnr.lookup'), [
            'pnr' => $booking->pnr,
            'contact' => $booking->contact_phone,
        ]);

        $response->assertOk();
        $response->assertViewHas('lookupBooking', fn ($lookupBooking) => $lookupBooking->is($booking->fresh()));
        $response->assertViewHas('lookupFailed', null);
    }

    public function test_lookup_shows_failed_state_for_wrong_contact_information(): void
    {
        ['trip' => $trip] = $this->createTripContext(BusLayoutType::TWO_PLUS_TWO);
        $user = User::factory()->create();
        $booking = $this->createConfirmedBooking($user, $trip, [1 => 'female']);

        $response = $this->post(route('pnr.lookup'), [
            'pnr' => $booking->pnr,
            'contact' => 'yanlis@example.com',
        ]);

        $response->assertOk();
        $response->assertViewHas('lookupBooking', null);
        $response->assertViewHas('lookupFailed', true);
    }
}
