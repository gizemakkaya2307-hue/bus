<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\PaymentStatus;
use App\Enums\TicketStatus;
use App\Events\Booking\BookingCancelled;
use App\Events\Booking\BookingConfirmed;
use App\Events\Booking\BookingPassengersCaptured;
use App\Events\Booking\SeatHoldCreated;
use App\Events\Booking\SeatHoldExpired;
use App\Events\Payment\PaymentSimulated;
use App\Events\Ticketing\TicketIssued;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\SeatLock;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Contracts\Cache\Lock;
use Illuminate\Database\QueryException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class BookingService
{
    public function __construct(
        private readonly SeatEligibilityService $seatEligibilityService,
        private readonly PaymentSimulationService $paymentSimulationService,
        private readonly DashboardService $dashboardService,
    ) {
    }

    /**
     * @param  array<int, array{seat_id:int|string, gender:string}>  $seatSelections
     */
    public function startBooking(User $user, Trip $trip, array $seatSelections): Booking
    {
        $locks = $this->acquireSeatMutexes($trip, $seatSelections);

        try {
            $booking = DB::transaction(function () use ($user, $trip, $seatSelections): Booking {
                $trip = Trip::query()
                    ->with(['bus', 'company', 'originCity', 'destinationCity'])
                    ->findOrFail($trip->id);

                $this->expirePendingBookings($trip->id);
                $this->seatEligibilityService->validateNewSeatSelection($trip, $seatSelections);

                $booking = Booking::query()->create([
                    'user_id' => $user->id,
                    'trip_id' => $trip->id,
                    'pnr' => $this->generatePnr(),
                    'status' => BookingStatus::PENDING,
                    'total_amount' => $trip->price * count($seatSelections),
                    'hold_expires_at' => now()->addMinutes(10),
                    'contact_email' => $user->email,
                    'contact_phone' => $user->phone,
                    'source_channel' => 'web',
                ]);

                try {
                    collect($seatSelections)->each(function (array $selection) use ($booking, $trip): void {
                        SeatLock::query()->create([
                            'trip_id' => $trip->id,
                            'bus_seat_id' => (int) $selection['seat_id'],
                            'booking_id' => $booking->id,
                            'passenger_gender' => $selection['gender'],
                            'expires_at' => $booking->hold_expires_at,
                        ]);
                    });
                } catch (QueryException $exception) {
                    if ($this->isSeatLockConflict($exception)) {
                        throw ValidationException::withMessages([
                            'seats' => 'Seçtiğiniz koltuk artık müsait değil.',
                        ]);
                    }

                    throw $exception;
                }

                $booking = $booking->load(['trip.company', 'trip.originCity', 'trip.destinationCity', 'seatLocks.busSeat']);
                event(new SeatHoldCreated($booking));
                event(new \App\Events\Booking\SeatLocked($booking, array_map(fn ($selection) => (int) $selection['seat_id'], $seatSelections)));

                return $booking;
            });

            $this->dashboardService->flush();

            return $booking;
        } finally {
            $this->releaseSeatMutexes($locks);
        }
    }

    /**
     * @param  array<int, array<string, mixed>>  $passengers
     */
    public function updatePassengers(Booking $booking, array $passengers): Booking
    {
        $booking = DB::transaction(function () use ($booking, $passengers): Booking {
            $booking = Booking::query()
                ->with(['trip', 'seatLocks.busSeat', 'passengers'])
                ->lockForUpdate()
                ->findOrFail($booking->id);

            $this->assertPendingBookingIsUsable($booking);

            $seatLockIds = $booking->seatLocks->pluck('bus_seat_id')->sort()->values()->all();
            $payloadSeatIds = collect($passengers)->pluck('bus_seat_id')->map(fn ($id) => (int) $id)->sort()->values()->all();

            if ($seatLockIds !== $payloadSeatIds) {
                throw ValidationException::withMessages([
                    'passengers' => 'Yolcu bilgileri seçilen koltuklarla eşleşmiyor.',
                ]);
            }

            $this->seatEligibilityService->validatePassengerAssignments(
                $booking,
                $passengers,
                'Kadın-erkek yan yana oturma kuralı nedeniyle bu koltuk seçilemez.',
            );

            foreach ($passengers as $passenger) {
                $seatLock = $booking->seatLocks->firstWhere('bus_seat_id', (int) $passenger['bus_seat_id']);

                $booking->passengers()->updateOrCreate(
                    ['bus_seat_id' => (int) $passenger['bus_seat_id']],
                    [
                        'first_name' => $passenger['first_name'],
                        'last_name' => $passenger['last_name'],
                        'identity_number' => preg_replace('/\D+/', '', $passenger['identity_number']),
                        'phone' => preg_replace('/\D+/', '', $passenger['phone']),
                        'email' => $passenger['email'] ?: null,
                        'gender' => $passenger['gender'],
                        'seat_number' => $seatLock?->busSeat?->seat_number,
                        'fare_amount' => $booking->trip->price,
                    ],
                );

                $seatLock?->update(['passenger_gender' => $passenger['gender']]);
            }

            $firstPassenger = collect($passengers)->first();
            $booking->update([
                'contact_email' => $firstPassenger['email'] ?: $booking->contact_email,
                'contact_phone' => preg_replace('/\D+/', '', $firstPassenger['phone']),
            ]);

            $booking = $booking->fresh(['passengers.busSeat', 'seatLocks.busSeat', 'trip.company']);
            event(new BookingPassengersCaptured($booking));

            return $booking;
        });

        $this->dashboardService->flush();

        return $booking;
    }

    /**
     * @param  array{card_holder_name:string,card_number:string,expiry_month:string,expiry_year:string,cvv:string}  $paymentData
     */
    public function confirmPayment(Booking $booking, array $paymentData): Booking
    {
        $seatSelections = $booking->seatLocks()
            ->get(['bus_seat_id', 'passenger_gender'])
            ->map(fn (SeatLock $lock): array => [
                'seat_id' => $lock->bus_seat_id,
                'gender' => $lock->passenger_gender?->value ?? 'female',
            ])
            ->all();

        $locks = $this->acquireSeatMutexes($booking->trip, $seatSelections);

        try {
            $booking = DB::transaction(function () use ($booking, $paymentData): Booking {
                $booking = Booking::query()
                    ->with(['trip', 'seatLocks.busSeat', 'passengers', 'tickets', 'payment'])
                    ->lockForUpdate()
                    ->findOrFail($booking->id);

                $this->assertPendingBookingIsUsable($booking);

                if ($booking->passengers->count() !== $booking->seatLocks->count()) {
                    throw ValidationException::withMessages([
                        'payment' => 'Ödeme öncesi tüm yolcu bilgilerini eksiksiz doldurun.',
                    ]);
                }

                $this->seatEligibilityService->validatePassengerAssignments(
                    $booking,
                    $booking->passengers->map(fn ($passenger): array => [
                        'bus_seat_id' => $passenger->bus_seat_id,
                        'gender' => $passenger->gender->value,
                    ])->all(),
                    'Kadın-erkek yan yana oturma kuralı nedeniyle bu koltuk seçilemez.',
                );

                $paymentResult = $this->paymentSimulationService->simulate($paymentData);

                Payment::query()->updateOrCreate(
                    ['booking_id' => $booking->id],
                    [
                        'status' => PaymentStatus::PAID,
                        'amount' => $booking->total_amount,
                        'provider' => 'demo',
                        'card_holder_name' => $paymentData['card_holder_name'],
                        'masked_card_number' => $paymentResult['masked_card_number'],
                        'transaction_reference' => $paymentResult['transaction_reference'],
                        'idempotency_key' => (string) Str::uuid(),
                        'paid_at' => now(),
                        'meta' => $paymentResult['meta'],
                    ],
                );

                foreach ($booking->passengers as $passenger) {
                    $booking->tickets()->updateOrCreate(
                        ['booking_passenger_id' => $passenger->id],
                        [
                            'trip_id' => $booking->trip_id,
                            'bus_seat_id' => $passenger->bus_seat_id,
                            'pnr' => $booking->pnr,
                            'ticket_number' => $this->generateTicketNumber(),
                            'status' => TicketStatus::ACTIVE,
                            'qr_payload' => "PNR:{$booking->pnr}|KOLTUK:{$passenger->seat_number}|YOLCU:{$passenger->full_name}",
                        ],
                    );
                }

                $booking->update([
                    'status' => BookingStatus::CONFIRMED,
                    'confirmed_at' => now(),
                    'hold_expires_at' => null,
                ]);

                $booking->seatLocks()->update([
                    'expires_at' => null,
                ]);

                $booking = $booking->fresh(['trip.company', 'trip.originCity', 'trip.destinationCity', 'passengers.busSeat', 'tickets', 'payment']);
                event(new PaymentSimulated($booking));
                event(new BookingConfirmed($booking));
                event(new TicketIssued($booking));

                return $booking;
            });

            $this->dashboardService->flush();

            return $booking;
        } finally {
            $this->releaseSeatMutexes($locks);
        }
    }

    public function cancelBooking(Booking $booking, ?User $actor = null): Booking
    {
        $booking = DB::transaction(function () use ($booking, $actor): Booking {
            $booking = Booking::query()
                ->with(['trip', 'payment', 'tickets'])
                ->lockForUpdate()
                ->findOrFail($booking->id);

            if (! $this->canCancel($booking, $actor)) {
                throw ValidationException::withMessages([
                    'booking' => 'Bu rezervasyon artık iptal edilemez.',
                ]);
            }

            $booking->tickets()->update([
                'status' => TicketStatus::CANCELLED,
                'cancelled_at' => now(),
            ]);

            if ($booking->payment) {
                $booking->payment->update([
                    'status' => PaymentStatus::REFUNDED,
                ]);
            }

            $booking->seatLocks()->delete();

            $booking->update([
                'status' => BookingStatus::CANCELLED,
                'cancelled_at' => now(),
                'hold_expires_at' => null,
                'cancel_reason' => $actor?->isAdmin() ? 'Admin işlemi ile iptal edildi.' : 'Kullanıcı tarafından iptal edildi.',
            ]);

            $booking = $booking->fresh(['trip.company', 'passengers', 'tickets', 'payment']);
            event(new BookingCancelled($booking, $actor?->id));

            return $booking;
        });

        $this->dashboardService->flush();

        return $booking;
    }

    public function canCancel(Booking $booking, ?User $actor = null): bool
    {
        if ($actor?->isAdmin()) {
            return true;
        }

        if (! $booking->isConfirmed()) {
            return false;
        }

        return $booking->trip?->departure_at?->gt(now()->addHours(6)) ?? false;
    }

    public function expirePendingBookings(?int $tripId = null): int
    {
        $expiredCount = DB::transaction(function () use ($tripId): int {
            $expiredBookings = Booking::query()
                ->when($tripId, static fn ($query) => $query->where('trip_id', $tripId))
                ->where('status', BookingStatus::PENDING)
                ->whereNotNull('hold_expires_at')
                ->where('hold_expires_at', '<=', now())
                ->with('seatLocks')
                ->lockForUpdate()
                ->get();

            foreach ($expiredBookings as $expiredBooking) {
                $expiredBooking->seatLocks()->delete();
                $expiredBooking->update([
                    'status' => BookingStatus::EXPIRED,
                    'hold_expires_at' => null,
                ]);

                event(new SeatHoldExpired($expiredBooking->fresh()));
            }

            return $expiredBookings->count();
        });

        if ($expiredCount > 0) {
            $this->dashboardService->flush();
        }

        return $expiredCount;
    }

    private function assertPendingBookingIsUsable(Booking $booking): void
    {
        if (! $booking->isPending()) {
            throw ValidationException::withMessages([
                'booking' => 'Bu rezervasyon işlenebilir durumda değil.',
            ]);
        }

        if ($booking->hold_expires_at?->isPast()) {
            $this->expirePendingBookings($booking->trip_id);

            throw ValidationException::withMessages([
                'booking' => 'Koltuk tutma süresi doldu. Lütfen yeniden seçim yapın.',
            ]);
        }
    }

    private function generatePnr(): string
    {
        do {
            $pnr = Str::upper(Str::random(6));
        } while (Booking::query()->where('pnr', $pnr)->exists());

        return $pnr;
    }

    private function generateTicketNumber(): string
    {
        do {
            $ticketNumber = 'TKT-'.Str::upper(Str::random(10));
        } while (\App\Models\Ticket::query()->where('ticket_number', $ticketNumber)->exists());

        return $ticketNumber;
    }

    private function isSeatLockConflict(QueryException $exception): bool
    {
        $message = Str::lower($exception->getMessage());

        return Str::contains($message, ['seat_locks', 'trip_seat_locks'])
            && (Str::contains($message, 'unique') || Str::contains($message, 'duplicate'));
    }

    /**
     * @param  array<int, array{seat_id:int|string, gender:string}>  $seatSelections
     * @return array<int, Lock>
     */
    private function acquireSeatMutexes(Trip $trip, array $seatSelections): array
    {
        $locks = [];
        $seatIds = collect($seatSelections)
            ->pluck('seat_id')
            ->map(fn ($seatId) => (int) $seatId)
            ->unique()
            ->sort()
            ->values();

        foreach ($seatIds as $seatId) {
            $lock = Cache::lock("trip:{$trip->id}:seat:{$seatId}", 10);

            if (! $lock->get()) {
                $this->releaseSeatMutexes($locks);

                throw ValidationException::withMessages([
                    'seats' => 'Seçtiğiniz koltuk artık müsait değil.',
                ]);
            }

            $locks[] = $lock;
        }

        return $locks;
    }

    /**
     * @param  array<int, Lock>  $locks
     */
    private function releaseSeatMutexes(array $locks): void
    {
        foreach ($locks as $lock) {
            rescue(static fn () => $lock->release(), report: false);
        }
    }
}
