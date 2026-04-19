<?php

namespace App\Services;

use App\Enums\BusLayoutType;
use App\Enums\PassengerGender;
use App\Models\Booking;
use App\Models\Bus;
use App\Models\SeatLock;
use App\Models\Trip;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class SeatLayoutService
{
    public function syncBusSeats(Bus $bus): void
    {
        DB::transaction(function () use ($bus): void {
            $bus->seats()->delete();

            $columns = $bus->layout_type->columns();
            $adjacencyPairs = $this->adjacencyPairs($bus->layout_type);
            $createdSeats = collect();
            $seatNumber = 1;

            for ($row = 1; $row <= $bus->row_count; $row++) {
                foreach ($columns as $column) {
                    $createdSeats->push($bus->seats()->create([
                        'seat_number' => (string) $seatNumber,
                        'seat_index' => $seatNumber,
                        'row_number' => $row,
                        'column_code' => $column,
                        'is_window' => in_array($column, ['A', 'D', 'C'], true) && $bus->layout_type === BusLayoutType::TWO_PLUS_ONE
                            ? in_array($column, ['A', 'C'], true)
                            : in_array($column, ['A', 'D'], true),
                    ]));

                    $seatNumber++;
                }
            }

            $createdByRowColumn = $createdSeats->keyBy(static fn ($seat) => "{$seat->row_number}-{$seat->column_code}");

            foreach ($createdSeats as $seat) {
                foreach ($adjacencyPairs as [$left, $right]) {
                    if ($seat->column_code === $left) {
                        $seat->update(['adjacent_seat_id' => $createdByRowColumn["{$seat->row_number}-{$right}"]?->id]);
                    }

                    if ($seat->column_code === $right) {
                        $seat->update(['adjacent_seat_id' => $createdByRowColumn["{$seat->row_number}-{$left}"]?->id]);
                    }
                }
            }
        });
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function buildSeatMap(Trip $trip, ?Booking $currentBooking = null): array
    {
        $trip->loadMissing('bus.seats', 'company', 'originCity', 'destinationCity');

        $activeLocks = $this->activeLocks($trip)
            ->keyBy('bus_seat_id');

        return $trip->bus->seats
            ->sortBy('seat_index')
            ->groupBy('row_number')
            ->map(function (Collection $rowSeats) use ($activeLocks, $currentBooking): array {
                return $rowSeats->map(function ($seat) use ($activeLocks, $currentBooking): array {
                    $lock = $activeLocks->get($seat->id);
                    $adjacentLock = $seat->adjacent_seat_id ? $activeLocks->get($seat->adjacent_seat_id) : null;
                    $isCurrentBookingSeat = $lock && $currentBooking && $lock->booking_id === $currentBooking->id;

                    $status = 'available';
                    if ($lock) {
                        if ($isCurrentBookingSeat && $currentBooking?->isPending()) {
                            $status = 'selected';
                        } elseif ($lock->expires_at) {
                            $status = 'held';
                        } else {
                            $status = 'sold';
                        }
                    }

                    $forbiddenGenders = [];
                    if ($adjacentLock && (!$currentBooking || $adjacentLock->booking_id !== $currentBooking->id) && $adjacentLock->passenger_gender) {
                        $forbiddenGenders[] = $adjacentLock->passenger_gender === PassengerGender::FEMALE
                            ? PassengerGender::MALE->value
                            : PassengerGender::FEMALE->value;
                    }

                    return [
                        'id' => $seat->id,
                        'seat_number' => $seat->seat_number,
                        'row_number' => $seat->row_number,
                        'column_code' => $seat->column_code,
                        'adjacent_seat_id' => $seat->adjacent_seat_id,
                        'is_window' => $seat->is_window,
                        'status' => $status,
                        'occupant_gender' => $lock?->passenger_gender?->value,
                        'forbidden_genders' => array_values(array_unique($forbiddenGenders)),
                    ];
                })->values()->all();
            })
            ->values()
            ->all();
    }

    /**
     * @return array<int, array{0:string,1:string}>
     */
    private function adjacencyPairs(BusLayoutType $layoutType): array
    {
        return match ($layoutType) {
            BusLayoutType::TWO_PLUS_ONE => [['A', 'B']],
            BusLayoutType::TWO_PLUS_TWO => [['A', 'B'], ['C', 'D']],
        };
    }

    /**
     * @return \Illuminate\Database\Eloquent\Collection<int, SeatLock>
     */
    private function activeLocks(Trip $trip)
    {
        return $trip->seatLocks()
            ->with('busSeat')
            ->where(function ($query): void {
                $query->whereNull('expires_at')->orWhere('expires_at', '>', now());
            })
            ->get();
    }
}
