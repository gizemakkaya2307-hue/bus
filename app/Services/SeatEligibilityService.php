<?php

namespace App\Services;

use App\Enums\PassengerGender;
use App\Models\Booking;
use App\Models\BusSeat;
use App\Models\SeatLock;
use App\Models\Trip;
use Illuminate\Support\Collection;
use Illuminate\Validation\ValidationException;

class SeatEligibilityService
{
    /**
     * @param  array<int, array{seat_id:int|string, gender:string}>  $seatSelections
     */
    public function validateNewSeatSelection(Trip $trip, array $seatSelections, ?Booking $booking = null, string $message = 'Bu koltuğun yanında farklı cinsiyetten bir yolcu bulunduğu için seçim yapılamaz.'): void
    {
        $normalizedSelections = $this->normalizeSelections($seatSelections);

        if ($normalizedSelections->isEmpty()) {
            throw ValidationException::withMessages([
                'seats' => 'Lütfen en az bir koltuk seçin.',
            ]);
        }

        if ($normalizedSelections->count() > 4) {
            throw ValidationException::withMessages([
                'seats' => 'Bir rezervasyonda en fazla 4 koltuk seçebilirsiniz.',
            ]);
        }

        $selectedSeats = BusSeat::query()
            ->where('bus_id', $trip->bus_id)
            ->whereIn('id', $normalizedSelections->keys())
            ->get()
            ->keyBy('id');

        if ($selectedSeats->count() !== $normalizedSelections->count()) {
            throw ValidationException::withMessages([
                'seats' => 'Seçilen koltuklardan biri geçersiz görünüyor.',
            ]);
        }

        $relatedSeatIds = $selectedSeats
            ->pluck('adjacent_seat_id')
            ->filter()
            ->merge($normalizedSelections->keys())
            ->unique()
            ->values();

        $activeLocks = $this->activeSeatLocks($trip, $relatedSeatIds->all())
            ->keyBy('bus_seat_id');

        foreach ($normalizedSelections as $seatId => $gender) {
            $currentLock = $activeLocks->get($seatId);

            if ($currentLock && (! $booking || $currentLock->booking_id !== $booking->id)) {
                throw ValidationException::withMessages([
                    'seats' => 'Seçtiğiniz koltuk artık müsait değil.',
                ]);
            }

            $seat = $selectedSeats->get($seatId);
            if (! $seat?->adjacent_seat_id) {
                continue;
            }

            if ($normalizedSelections->has($seat->adjacent_seat_id)) {
                continue;
            }

            $adjacentLock = $activeLocks->get($seat->adjacent_seat_id);
            if (! $adjacentLock || ($booking && $adjacentLock->booking_id === $booking->id)) {
                continue;
            }

            if ($adjacentLock->passenger_gender && $adjacentLock->passenger_gender !== $gender) {
                throw ValidationException::withMessages([
                    'seats' => $message,
                ]);
            }
        }
    }

    /**
     * @param  array<int, array{bus_seat_id:int|string, gender:string}>  $passengerPayloads
     */
    public function validatePassengerAssignments(Booking $booking, array $passengerPayloads, string $message = 'Kadın-erkek yan yana oturma kuralı nedeniyle bu koltuk seçilemez.'): void
    {
        $seatSelections = collect($passengerPayloads)
            ->map(static fn (array $passenger): array => [
                'seat_id' => $passenger['bus_seat_id'],
                'gender' => $passenger['gender'],
            ])
            ->values()
            ->all();

        $this->validateNewSeatSelection($booking->trip, $seatSelections, $booking, $message);
    }

    /**
     * @param  array<int, array{seat_id:int|string, gender:string}>  $seatSelections
     * @return Collection<int, PassengerGender>
     */
    private function normalizeSelections(array $seatSelections): Collection
    {
        return collect($seatSelections)
            ->mapWithKeys(static function (array $selection): array {
                return [
                    (int) $selection['seat_id'] => PassengerGender::from($selection['gender']),
                ];
            });
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, SeatLock>
     */
    private function activeSeatLocks(Trip $trip, array $seatIds)
    {
        return SeatLock::query()
            ->where('trip_id', $trip->id)
            ->whereIn('bus_seat_id', $seatIds)
            ->where(function ($query): void {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->lockForUpdate()
            ->get();
    }
}
