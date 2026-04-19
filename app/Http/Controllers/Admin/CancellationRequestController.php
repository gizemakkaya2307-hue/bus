<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CancellationRequest;
use App\Services\BookingService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CancellationRequestController extends Controller
{
    public function index(Request $request): View
    {
        $query = CancellationRequest::query()
            ->with(['booking.user', 'booking.trip.company'])
            ->latest();

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->get('search')) {
            $query->whereHas('booking', fn ($q) => $q->where('pnr', 'like', "%{$search}%"))
                ->orWhereHas('booking.user', fn ($q) => $q->where('name', 'like', "%{$search}%"));
        }

        $requests = $query->paginate(20)->appends($request->query());

        return view('admin.cancellations.index', compact('requests', 'request'));
    }

    public function approve(CancellationRequest $request, BookingService $bookingService): RedirectResponse
    {
        $bookingService->cancelBooking($request->booking);

        $request->update(['status' => 'approved', 'processed_at' => now()]);

        return redirect()->route('admin.cancellations.index')->with('status', 'İptal talebi onaylandı.');
    }

    public function reject(CancellationRequest $request): RedirectResponse
    {
        $request->update(['status' => 'rejected', 'processed_at' => now()]);

        return redirect()->route('admin.cancellations.index')->with('status', 'İptal talebi reddedildi.');
    }
}

