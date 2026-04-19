<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $query = Payment::query()
            ->with(['booking.trip.company', 'booking.user'])
            ->latest();

        if ($status = $request->get('status')) {
            $query->where('status', $status);
        }

        if ($search = $request->get('search')) {
            $query->where('transaction_reference', 'like', "%{$search}%")
                ->orWhereHas('booking.user', fn ($q) => $q->where('name', 'like', "%{$search}%"));
        }

        if ($dateFrom = $request->get('date_from')) {
            $query->whereDate('paid_at', '>=', $dateFrom);
        }

        if ($dateTo = $request->get('date_to')) {
            $query->whereDate('paid_at', '<=', $dateTo);
        }

        $payments = $query->paginate(20)->appends($request->query());

        return view('admin.payments.index', compact('payments', 'request'));
    }

    public function show(Payment $payment): View
    {
        $payment->load(['booking.trip.company', 'booking.passengers.busSeat', 'booking.user']);

        return view('admin.payments.show', compact('payment'));
    }
}

