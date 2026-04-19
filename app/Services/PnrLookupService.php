<?php

namespace App\Services;

use App\Models\Booking;

class PnrLookupService
{
    public function lookup(string $pnr, string $contact): ?Booking
    {
        $normalizedContact = preg_replace('/\D+/', '', $contact);

        return Booking::query()
            ->with(['trip.company', 'trip.originCity', 'trip.destinationCity', 'passengers', 'tickets'])
            ->where('pnr', strtoupper($pnr))
            ->where(function ($query) use ($contact, $normalizedContact): void {
                $query->where('contact_email', strtolower($contact))
                    ->orWhere('contact_phone', $normalizedContact);
            })
            ->first();
    }
}
