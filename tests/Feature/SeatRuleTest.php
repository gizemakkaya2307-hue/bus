<?php

namespace Tests\Feature;

use App\Enums\BookingStatus;
use App\Enums\BusLayoutType;
use App\Models\User;
use App\Services\BookingService;
use Illuminate\Support\Facades\Cache;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\Concerns\BuildsTripContext;
use Tests\TestCase;

class SeatRuleTest extends TestCase
{
    use BuildsTripContext;
    use RefreshDatabase;

    public function test_opposite_gender_cannot_buy_adjacent_seat_when_neighbor_was_already_sold(): void
    {
        ['trip' => $trip] = $this->createTripContext(BusLayoutType::TWO_PLUS_TWO);
        $this->createConfirmedBooking(User::factory()->create(), $trip, [1 => 'female']);

        try {
            app(BookingService::class)->startBooking(
                User::factory()->create(),
                $trip,
                [$this->seatSelection($this->seatByNumber($trip, 2), 'male')],
            );

            $this->fail('Karşı cins komşuluk kuralı ihlal edilmemeliydi.');
        } catch (ValidationException $exception) {
            $this->assertSame(
                'Bu koltuğun yanında farklı cinsiyetten bir yolcu bulunduğu için seçim yapılamaz.',
                $exception->errors()['seats'][0],
            );
        }
    }

    public function test_same_gender_can_buy_adjacent_seat(): void
    {
        ['trip' => $trip] = $this->createTripContext(BusLayoutType::TWO_PLUS_TWO);
        $this->createConfirmedBooking(User::factory()->create(), $trip, [1 => 'female']);

        $booking = app(BookingService::class)->startBooking(
            User::factory()->create(),
            $trip,
            [$this->seatSelection($this->seatByNumber($trip, 2), 'female')],
        );

        $this->assertSame(BookingStatus::PENDING, $booking->status);
        $this->assertCount(1, $booking->seatLocks);
    }

    public function test_adjacent_mixed_gender_is_allowed_when_bought_in_same_booking(): void
    {
        ['trip' => $trip] = $this->createTripContext(BusLayoutType::TWO_PLUS_TWO);
        $user = User::factory()->create();

        $booking = app(BookingService::class)->startBooking(
            $user,
            $trip,
            [
                $this->seatSelection($this->seatByNumber($trip, 1), 'female'),
                $this->seatSelection($this->seatByNumber($trip, 2), 'male'),
            ],
        );

        app(BookingService::class)->updatePassengers($booking, [
            $this->passengerPayload($this->seatByNumber($trip, 1), 'female', 1),
            $this->passengerPayload($this->seatByNumber($trip, 2), 'male', 2),
        ]);

        $confirmedBooking = app(BookingService::class)->confirmPayment($booking, $this->demoPaymentData());

        $this->assertSame(BookingStatus::CONFIRMED, $confirmedBooking->status);
        $this->assertCount(2, $confirmedBooking->tickets);
    }

    public function test_single_side_seat_in_two_plus_one_layout_has_no_gender_restriction(): void
    {
        ['trip' => $trip] = $this->createTripContext(BusLayoutType::TWO_PLUS_ONE);
        $this->createConfirmedBooking(User::factory()->create(), $trip, [1 => 'female']);

        $booking = app(BookingService::class)->startBooking(
            User::factory()->create(),
            $trip,
            [$this->seatSelection($this->seatByNumber($trip, 3), 'male')],
        );

        $this->assertSame(BookingStatus::PENDING, $booking->status);
    }

    public function test_same_seat_cannot_be_sold_twice(): void
    {
        ['trip' => $trip] = $this->createTripContext(BusLayoutType::TWO_PLUS_TWO);
        $this->createConfirmedBooking(User::factory()->create(), $trip, [1 => 'female']);

        try {
            app(BookingService::class)->startBooking(
                User::factory()->create(),
                $trip,
                [$this->seatSelection($this->seatByNumber($trip, 1), 'female')],
            );

            $this->fail('Aynı koltuğun ikinci kez satışı engellenmeliydi.');
        } catch (ValidationException $exception) {
            $this->assertSame(
                'Seçtiğiniz koltuk artık müsait değil.',
                $exception->errors()['seats'][0],
            );
        }
    }

    public function test_distributed_lock_blocks_parallel_sale_attempt_for_same_seat(): void
    {
        ['trip' => $trip] = $this->createTripContext(BusLayoutType::TWO_PLUS_TWO);
        $seat = $this->seatByNumber($trip, 1);
        $lock = Cache::lock("trip:{$trip->id}:seat:{$seat->id}", 10);

        $this->assertTrue($lock->get());

        try {
            app(BookingService::class)->startBooking(
                User::factory()->create(),
                $trip,
                [$this->seatSelection($seat, 'female')],
            );

            $this->fail('Dağıtık kilit aynı koltuğa paralel satış denemesini engellemeliydi.');
        } catch (ValidationException $exception) {
            $this->assertSame(
                'Seçtiğiniz koltuk artık müsait değil.',
                $exception->errors()['seats'][0],
            );
        } finally {
            $lock->release();
        }
    }
}
