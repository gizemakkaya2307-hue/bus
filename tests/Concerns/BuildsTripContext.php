<?php

namespace Tests\Concerns;

use App\Enums\BusLayoutType;
use App\Models\Booking;
use App\Models\Bus;
use App\Models\BusSeat;
use App\Models\City;
use App\Models\Company;
use App\Models\Trip;
use App\Models\User;
use App\Services\BookingService;
use App\Services\SeatLayoutService;
use Illuminate\Support\Arr;
use Illuminate\Support\Carbon;

trait BuildsTripContext
{
    protected function createTripContext(
        BusLayoutType $layoutType = BusLayoutType::TWO_PLUS_TWO,
        array $tripOverrides = [],
        array $busOverrides = [],
    ): array {
        $origin = City::factory()->create();
        $destination = City::factory()->create();
        $company = Company::factory()->create();

        $rowCount = $layoutType === BusLayoutType::TWO_PLUS_ONE ? 14 : 12;
        $bus = Bus::factory()->create(array_merge([
            'company_id' => $company->id,
            'layout_type' => $layoutType,
            'row_count' => $rowCount,
            'seat_capacity' => $layoutType->seatsPerRow() * $rowCount,
        ], $busOverrides));

        app(SeatLayoutService::class)->syncBusSeats($bus);

        $departureAt = Carbon::parse($tripOverrides['departure_at'] ?? now()->addDays(2)->setTime(9, 0));
        $durationMinutes = (int) ($tripOverrides['duration_minutes'] ?? 300);

        $trip = Trip::query()->create(array_merge([
            'company_id' => $company->id,
            'bus_id' => $bus->id,
            'origin_city_id' => $origin->id,
            'destination_city_id' => $destination->id,
            'departure_at' => $departureAt,
            'arrival_at' => $departureAt->copy()->addMinutes($durationMinutes),
            'duration_minutes' => $durationMinutes,
            'price' => $tripOverrides['price'] ?? 450,
            'status' => 'active',
            'boarding_point' => 'Merkez Otogar',
            'dropping_point' => 'Şehir Terminali',
        ], Arr::except($tripOverrides, ['departure_at', 'duration_minutes'])));

        return compact('origin', 'destination', 'company', 'bus', 'trip');
    }

    protected function seatByNumber(Trip $trip, int|string $seatNumber): BusSeat
    {
        $trip->loadMissing('bus.seats');

        return $trip->bus->seats->firstWhere('seat_number', (string) $seatNumber);
    }

    protected function seatSelection(BusSeat $seat, string $gender): array
    {
        return [
            'seat_id' => $seat->id,
            'gender' => $gender,
        ];
    }

    protected function passengerPayload(BusSeat $seat, string $gender, int $sequence = 1, array $overrides = []): array
    {
        return array_merge([
            'bus_seat_id' => $seat->id,
            'first_name' => 'Yolcu'.$sequence,
            'last_name' => 'Test'.$sequence,
            'identity_number' => $this->validIdentityNumber($sequence),
            'phone' => '0555'.str_pad((string) $sequence, 7, '0', STR_PAD_LEFT),
            'email' => 'yolcu'.$sequence.'@example.com',
            'gender' => $gender,
        ], $overrides);
    }

    protected function demoPaymentData(): array
    {
        return [
            'card_holder_name' => 'Test Kullanici',
            'card_number' => '4111 1111 1111 1111',
            'expiry_month' => '12',
            'expiry_year' => '29',
            'cvv' => '123',
        ];
    }

    protected function createConfirmedBooking(User $user, Trip $trip, array $seatGenderMap): Booking
    {
        $bookingService = app(BookingService::class);
        $seatNumbers = array_keys($seatGenderMap);

        $booking = $bookingService->startBooking(
            $user,
            $trip,
            collect($seatGenderMap)->map(
                fn (string $gender, int|string $seatNumber): array => $this->seatSelection(
                    $this->seatByNumber($trip, $seatNumber),
                    $gender,
                ),
            )->values()->all(),
        );

        $bookingService->updatePassengers(
            $booking,
            collect(array_values($seatGenderMap))->map(function (string $gender, int $index) use ($seatNumbers, $trip): array {
                return $this->passengerPayload(
                    $this->seatByNumber($trip, $seatNumbers[$index]),
                    $gender,
                    $index + 1,
                );
            })->all(),
        );

        return $bookingService->confirmPayment($booking, $this->demoPaymentData());
    }

    protected function validIdentityNumber(int $seed = 1): string
    {
        $firstNineDigits = str_pad((string) max($seed, 1), 9, '0', STR_PAD_LEFT);

        if ($firstNineDigits[0] === '0') {
            $firstNineDigits = '1'.substr($firstNineDigits, 1);
        }

        $digits = array_map('intval', str_split($firstNineDigits));
        $oddSum = $digits[0] + $digits[2] + $digits[4] + $digits[6] + $digits[8];
        $evenSum = $digits[1] + $digits[3] + $digits[5] + $digits[7];
        $tenthDigit = (($oddSum * 7) - $evenSum) % 10;

        if ($tenthDigit < 0) {
            $tenthDigit += 10;
        }

        $digits[] = $tenthDigit;
        $digits[] = array_sum($digits) % 10;

        return implode('', $digits);
    }
}
