<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class BookingController extends Controller
{
    public function index(): View
    {
        return view('admin.bookings.index', [
            'bookings' => Booking::query()
                ->with(['user', 'trip.company', 'passengers'])
                ->latest()
                ->paginate(20),
        ]);
    }

    public function show(Booking $booking): View
    {
        $booking->load(['user', 'trip.company', 'trip.originCity', 'trip.destinationCity', 'passengers', 'tickets', 'payment']);

        return view('admin.bookings.show', [
            'booking' => $booking,
        ]);
    }

    public function cancel(Booking $booking, BookingService $bookingService): RedirectResponse
    {
        $bookingService->cancelBooking($booking, request()->user());

        return redirect()->route('admin.bookings.show', $booking)->with('status', 'Rezervasyon iptal edildi.');
    }
}
