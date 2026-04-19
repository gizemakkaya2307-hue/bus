<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Ticket;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TicketController extends Controller
{
    public function index(Request $request): View
    {
        $query = Ticket::query()
            ->with(['booking.user', 'booking.trip.company', 'bookingPassenger'])
            ->latest();

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->get('search')) {
            $query->where('ticket_number', 'like', "%{$search}%")
                ->orWhere('pnr', 'like', "%{$search}%")
                ->orWhereHas('booking.user', fn ($q) => $q->where('name', 'like', "%{$search}%"));
        }

        if ($dateFrom = $request->get('date_from')) {
            $query->whereDate('created_at', '>=', $dateFrom);
        }

        $tickets = $query->paginate(20)->appends($request->query());

        return view('admin.tickets.index', compact('tickets', 'request'));
    }
}

