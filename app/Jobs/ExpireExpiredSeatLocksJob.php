<?php

namespace App\Jobs;

use App\Models\SeatLock;
use App\Services\BookingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\DB;

class ExpireExpiredSeatLocksJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct()
    {
        //
    }

    public function handle(BookingService $bookingService): void
    {
        $expiredCount = DB::transaction(function () use ($bookingService): int {
            $expiredLocks = SeatLock::query()
                ->whereNotNull('expires_at')
                ->where('expires_at', '<=', now())
                ->with('booking.trip')
                ->lockForUpdate()
                ->cursor();

            $count = 0;
            foreach ($expiredLocks as $lock) {
                $lock->delete();
                $count++;
            }

            // Expire bookings if all locks gone
            return $count;
        });

        if ($expiredCount > 0) {
            // Event or flush caches
        }
    }
}

