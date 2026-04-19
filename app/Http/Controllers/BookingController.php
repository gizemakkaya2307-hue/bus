<?php

namespace App\Http\Controllers;

use App\Http\Requests\PassengerInfoRequest;
use App\Http\Requests\PaymentRequest;
use App\Http\Requests\PnrLookupRequest;
use App\Http\Requests\SeatSelectionRequest;
use App\Models\Booking;
use App\Models\Trip;
use App\Services\BookingService;
use App\Services\PnrLookupService;
use App\Services\SeatLayoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function seatSelection(Trip $trip, SeatLayoutService $seatLayoutService): View
    {
        $trip->load(['company', 'bus.seats', 'originCity', 'destinationCity']);

        return view('bookings.seats', [
            'trip' => $trip,
            'seatMap' => $seatLayoutService->buildSeatMap($trip),
        ]);
    }

    public function storeSeatSelection(SeatSelectionRequest $request, Trip $trip, BookingService $bookingService): RedirectResponse
    {
        $booking = $bookingService->startBooking($request->user(), $trip, $request->validated('seats'));

        return redirect()
            ->route('bookings.passengers.edit', $booking)
            ->with('status', 'Koltuklarınız 10 dakika boyunca sizin için tutuldu.');
    }

    public function editPassengers(Booking $booking): View
    {
        $this->authorizeBooking($booking);
        $booking->load(['trip.company', 'trip.originCity', 'trip.destinationCity', 'seatLocks.busSeat', 'passengers']);

        return view('bookings.passengers', [
            'booking' => $booking,
        ]);
    }

    public function updatePassengers(PassengerInfoRequest $request, Booking $booking, BookingService $bookingService): RedirectResponse
    {
        $this->authorizeBooking($booking);
        $bookingService->updatePassengers($booking, $request->validated('passengers'));

        return redirect()
            ->route('bookings.payment.show', $booking)
            ->with('status', 'Yolcu bilgileri kaydedildi. Ödeme adımına geçebilirsiniz.');
    }

    public function showPayment(Booking $booking): View
    {
        $this->authorizeBooking($booking);
        $booking->load(['trip.company', 'trip.originCity', 'trip.destinationCity', 'passengers', 'seatLocks.busSeat']);

        return view('bookings.payment', [
            'booking' => $booking,
        ]);
    }

    public function processPayment(PaymentRequest $request, Booking $booking, BookingService $bookingService): RedirectResponse
    {
        $this->authorizeBooking($booking);
        $booking = $bookingService->confirmPayment($booking, $request->validated());

        return redirect()->route('bookings.success', $booking);
    }

    public function success(Booking $booking): View
    {
        $this->authorizeBooking($booking);
        abort_unless($booking->isConfirmed(), 404);
        $booking->load(['trip.company', 'trip.originCity', 'trip.destinationCity', 'passengers', 'tickets', 'payment']);

        return view('bookings.success', [
            'booking' => $booking,
        ]);
    }

    public function tickets(Request $request): View
    {
        $bookings = $request->user()
            ->bookings()
            ->with(['trip.company', 'trip.originCity', 'trip.destinationCity', 'passengers', 'payment'])
            ->latest()
            ->get();

        return view('tickets.index', [
            'upcomingBookings' => $bookings->filter(fn ($booking) => $booking->trip?->departure_at?->isFuture()),
            'pastBookings' => $bookings->filter(fn ($booking) => ! $booking->trip?->departure_at?->isFuture()),
        ]);
    }

    public function showTicket(Booking $booking): View
    {
        $this->authorizeBooking($booking);
        $booking->load(['trip.company', 'trip.originCity', 'trip.destinationCity', 'passengers', 'tickets', 'payment']);

        return view('tickets.show', [
            'booking' => $booking,
        ]);
    }

    public function cancel(Booking $booking, Request $request, BookingService $bookingService): RedirectResponse
    {
        $this->authorizeBooking($booking);
        $bookingService->cancelBooking($booking, $request->user());

        return redirect()
            ->route('tickets.show', $booking)
            ->with('status', 'Rezervasyonunuz iptal edildi.');
    }

    public function pnrForm(): View
    {
        return view('tickets.pnr');
    }

    public function pnrLookup(PnrLookupRequest $request, PnrLookupService $pnrLookupService): View
    {
        $booking = $pnrLookupService->lookup($request->validated('pnr'), $request->validated('contact'));

        return view('tickets.pnr', [
            'lookupBooking' => $booking,
            'lookupFailed' => $booking === null,
        ]);
    }

    private function authorizeBooking(Booking $booking): void
    {
        $user = request()->user();
        abort_unless($user && ($user->id === $booking->user_id || $user->isAdmin()), 403);
    }
}
