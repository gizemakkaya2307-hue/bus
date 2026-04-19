<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\BusLayoutType;
use App\Enums\PaymentStatus;
use App\Enums\TicketStatus;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Concerns\BuildsTripContext;
use Tests\TestCase;

class BookingCancellationTest extends TestCase
{
    use BuildsTripContext;
    use RefreshDatabase;

    public function test_confirmed_booking_can_be_cancelled_more_than_six_hours_before_departure(): void
    {
        ['trip' => $trip] = $this->createTripContext(
            BusLayoutType::TWO_PLUS_TWO,
            ['departure_at' => now()->addDay()],
        );

        $user = User::factory()->create();
        $booking = $this->createConfirmedBooking($user, $trip, [1 => 'female']);

        $this->actingAs($user)
            ->from(route('tickets.show', $booking))
            ->post(route('tickets.cancel', $booking))
            ->assertRedirect(route('tickets.show', $booking));

        $booking->refresh();

        $this->assertSame(BookingStatus::CANCELLED, $booking->status);
        $this->assertSame(PaymentStatus::REFUNDED, $booking->payment->fresh()->status);
        $this->assertTrue($booking->tickets->fresh()->every(
            fn ($ticket) => $ticket->status === TicketStatus::CANCELLED,
        ));
        $this->assertDatabaseCount('seat_locks', 0);
    }

    public function test_confirmed_booking_cannot_be_cancelled_within_six_hours_of_departure(): void
    {
        ['trip' => $trip] = $this->createTripContext(
            BusLayoutType::TWO_PLUS_TWO,
            ['departure_at' => now()->addHours(5)],
        );

        $user = User::factory()->create();
        $booking = $this->createConfirmedBooking($user, $trip, [1 => 'female']);

        $this->actingAs($user)
            ->from(route('tickets.show', $booking))
            ->post(route('tickets.cancel', $booking))
            ->assertSessionHasErrors('booking')
            ->assertRedirect(route('tickets.show', $booking));

        $this->assertSame(BookingStatus::CONFIRMED, $booking->fresh()->status);
    }
}
