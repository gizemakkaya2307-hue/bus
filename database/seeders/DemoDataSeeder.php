<?php

namespace Database\Seeders;

use App\Enums\BusLayoutType;
use App\Enums\PaymentStatus;
use App\Enums\SeatLockStatus;
use App\Enums\TicketStatus;
use App\Models\Booking;
use App\Models\BookingPassenger;
use App\Models\BusSeat;
use App\Models\Payment;
use App\Models\SeatLock;
use App\Models\Ticket;
use App\Models\Trip;
use App\Models\User;
use App\Services\BookingService;
use App\Services\SeatLayoutService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $users = User::query()->limit(3)->get();
        $trips = Trip::query()->with('bus')->limit(5)->get();

        $seatLayoutService = app(SeatLayoutService::class);
        $bookingService = app(BookingService::class);

        foreach (range(1, 8) as $i) {
            $user = $users->random();
            $trip = $trips->random();

            // Random seats, mixed gender
            $seats = $trip->bus->busSeats()->inRandomOrder()->limit(2 + ($i % 3))->get();
            $seatSelections = $seats->map(fn ($seat) => [
                'seat_id' => $seat->id,
                'gender' => rand(0, 1) ? 'female' : 'male',
            ])->toArray();

            try {
                $booking = $bookingService->startBooking($user, $trip, $seatSelections);

                // Passengers
                $names = [['Ayşe', 'Yılmaz'], ['Mehmet', 'Kaya'], ['Fatma', 'Öztürk'], ['Ali', 'Demir']];
                foreach ($booking->seatLocks as $lockIndex => $lock) {
                    [$first, $last] = $names[array_rand($names)];
                    BookingPassenger::query()->create([
                        'booking_id' => $booking->id,
                        'bus_seat_id' => $lock->bus_seat_id,
                        'first_name' => $first,
                        'last_name' => $last,
                        'identity_number' => '1234567890' . rand(10, 99),
                        'phone' => '05' . rand(30, 59) . rand(100000, 999999),
                        'gender' => $lock->passenger_gender,
                        'seat_number' => $lock->busSeat->seat_number,
                        'fare_amount' => $trip->price,
                    ]);
                }

                // Demo payment
                Payment::query()->create([
                    'booking_id' => $booking->id,
                    'status' => rand(0, 2) ? PaymentStatus::PAID : PaymentStatus::FAILED,
                    'amount' => $booking->total_amount,
                    'provider' => 'demo',
                    'masked_card_number' => '**** **** **** ' . rand(1000, 9999),
                    'transaction_reference' => 'TXN-' . Str::upper(Str::random(8)),
                    'idempotency_key' => Str::uuid(),
                    'paid_at' => now()->subHours(rand(1, 48)),
                ]);

                // Tickets (if confirmed)
                if (rand(0, 1)) {
                    $booking->update(['status' => 'confirmed']);
                    foreach ($booking->passengers as $passenger) {
                        Ticket::query()->create([
                            'booking_id' => $booking->id,
                            'booking_passenger_id' => $passenger->id,
                            'trip_id' => $trip->id,
                            'bus_seat_id' => $passenger->bus_seat_id,
                            'pnr' => $booking->pnr,
                            'ticket_number' => 'TKT-' . Str::upper(Str::random(8)),
                            'status' => TicketStatus::ACTIVE,
                            'qr_payload' => 'PNR:' . $booking->pnr . '|KOLTUK:' . $passenger->seat_number,
                        ]);
                    }
                }

            } catch (\Throwable $e) {
                // Skip failed demos
            }
        }

        // Active seat locks for dashboard
        $recentTrip = $trips->last();
        BusSeat::factory()->count(3)->create([
            'bus_id' => $recentTrip->bus_id,
        ]);
        SeatLock::factory()->count(2)->create([
            'trip_id' => $recentTrip->id,
        ]);
    }
}

