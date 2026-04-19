<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Enums\NotificationStatus;
use App\Enums\OutboxStatus;
use App\Enums\UserStatus;
use App\Models\AuditLog;
use App\Models\Booking;
use App\Models\NotificationLog;
use App\Models\OutboxMessage;
use App\Models\Ticket;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Support\Facades\Cache;

class DashboardService
{
    /**
     * @return array<string, mixed>
     */
    public function metrics(): array
    {
        return Cache::remember('admin:dashboard:metrics', now()->addSeconds(45), function (): array {
            return [
                'users_count' => User::count(),
                'active_users_count' => User::query()->where('status', UserStatus::ACTIVE)->count(),
                'pending_users_count' => User::query()->where('status', UserStatus::PENDING_VERIFICATION)->count(),
                'trips_count' => Trip::count(),
                'tickets_count' => Ticket::count(),
                'confirmed_bookings_count' => Booking::query()->where('status', BookingStatus::CONFIRMED)->count(),
                'revenue_total' => Booking::query()
                    ->where('status', BookingStatus::CONFIRMED)
                    ->sum('total_amount'),
                'outbox_pending_count' => OutboxMessage::query()
                    ->whereIn('status', [OutboxStatus::PENDING, OutboxStatus::FAILED])
                    ->count(),
                'failed_notifications_count' => NotificationLog::query()
                    ->where('status', NotificationStatus::FAILED)
                    ->count(),
                'today_tickets' => Ticket::query()->whereDate('created_at', today())->count(),
                'active_locks' => SeatLock::query()->where('expires_at', '>', now())->count(),
                'audit_logs_count' => AuditLog::count(),
                'recent_bookings' => Booking::query()
                    ->with(['user', 'trip.company'])
                    ->latest()
                    ->take(8)
                    ->get(),
                'recent_outbox' => OutboxMessage::query()
                    ->latest()
                    ->take(6)
                    ->get(),
                'recent_notifications' => NotificationLog::query()
                    ->with('user')
                    ->latest()
                    ->take(6)
                    ->get(),
            ];
        });
    }

    public function flush(): void
    {
        Cache::forget('admin:dashboard:metrics');
    }
}
