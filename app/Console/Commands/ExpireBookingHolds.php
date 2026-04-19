<?php

namespace App\Console\Commands;

use App\Services\BookingService;
use Illuminate\Console\Command;

class ExpireBookingHolds extends Command
{
    protected $signature = 'bookings:expire-holds';

    protected $description = 'Süresi dolan bekleyen rezervasyonları temizler.';

    public function handle(BookingService $bookingService): int
    {
        $expiredCount = $bookingService->expirePendingBookings();

        $this->info($expiredCount.' adet bekleyen rezervasyon temizlendi.');

        return self::SUCCESS;
    }
}
