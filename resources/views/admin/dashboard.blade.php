@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
    <div class="space-y-6">
        <div class="surface-card p-6 sm:p-8">
            <p class="text-sm font-semibold uppercase tracking-[0.22em] text-cyan-700">Yönetim Paneli</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Operasyon Özeti</h1>
            <p class="mt-2 text-sm text-slate-500">Kullanıcı, rezervasyon, event ve bildirim akışını tek ekranda izleyin.</p>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            <div class="stats-card">
                <p class="text-sm text-slate-500">Toplam Kullanıcı</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $metrics['users_count'] }}</p>
                <p class="mt-2 text-xs text-slate-500">{{ $metrics['active_users_count'] }} aktif / {{ $metrics['pending_users_count'] }} doğrulama bekliyor</p>
            </div>
            <div class="stats-card">
                <p class="text-sm text-slate-500">Toplam Sefer</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $metrics['trips_count'] }}</p>
                <p class="mt-2 text-xs text-slate-500">{{ $metrics['confirmed_bookings_count'] }} onaylı rezervasyon</p>
            </div>
            <div class="stats-card">
                <p class="text-sm text-slate-500">Toplam Bilet</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $metrics['tickets_count'] }}</p>
                <p class="mt-2 text-xs text-slate-500">{{ $metrics['audit_logs_count'] }} audit kaydı</p>
            </div>
<div class="stats-card">
                <p class="text-sm text-slate-500">Bugün Bilet</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $metrics['today_tickets'] }}</p>
                <p class="mt-2 text-xs text-slate-500">Satılan bilet sayısı</p>
            </div>
            <div class="stats-card">
                <p class="text-sm text-slate-500">Aktif Kilit</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $metrics['active_locks'] }}</p>
                <p class="mt-2 text-xs text-slate-500">Seat lock sayısı</p>
            </div>
            <div class="stats-card">
                <p class="text-sm text-slate-500">Toplam Gelir</p>
                <p class="mt-3 text-3xl font-semibold text-slate-900">{{ number_format($metrics['revenue_total'], 0, ',', '.') }} TL</p>
                <p class="mt-2 text-xs text-slate-500">{{ $metrics['outbox_pending_count'] }} outbox bekliyor / {{ $metrics['failed_notifications_count'] }} başarısız bildirim</p>
            </div>
        </div>

        <div class="grid gap-6 xl:grid-cols-2">
            <div class="surface-card p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-slate-900">Son Rezervasyonlar</h2>
                    <a href="{{ route('admin.bookings.index') }}" class="btn-secondary">Tümünü Gör</a>
                </div>
                <div class="mt-6 overflow-x-auto">
                    <table class="min-w-full text-left text-sm text-slate-600">
                        <thead>
                            <tr class="border-b border-slate-200 text-slate-500">
                                <th class="pb-3 font-medium">PNR</th>
                                <th class="pb-3 font-medium">Kullanıcı</th>
                                <th class="pb-3 font-medium">Firma</th>
                                <th class="pb-3 font-medium">Durum</th>
                                <th class="pb-3 font-medium">Toplam</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($metrics['recent_bookings'] as $booking)
                                <tr class="border-b border-slate-100">
                                    <td class="py-4 font-semibold text-slate-900">{{ $booking->pnr }}</td>
                                    <td class="py-4">{{ $booking->user?->name ?? 'Misafir' }}</td>
                                    <td class="py-4">{{ $booking->trip?->company?->name }}</td>
                                    <td class="py-4">{{ $booking->status->label() }}</td>
                                    <td class="py-4">{{ number_format($booking->total_amount, 0, ',', '.') }} TL</td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-6 text-center text-slate-500">Henüz rezervasyon bulunmuyor.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            <div class="surface-card p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-slate-900">Outbox Durumu</h2>
                    <a href="{{ route('admin.outbox.index') }}" class="btn-secondary">Outbox</a>
                </div>
                <div class="mt-6 space-y-3">
                    @forelse ($metrics['recent_outbox'] as $message)
                        <div class="soft-card flex items-start justify-between gap-4 px-4 py-4">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $message->event_name }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ $message->topic }} • {{ $message->created_at?->format('d.m.Y H:i') }}</p>
                            </div>
                            <span class="badge-chip">{{ $message->status->label() }}</span>
                        </div>
                    @empty
                        <div class="soft-card p-5 text-sm text-slate-500">Henüz outbox kaydı oluşmadı.</div>
                    @endforelse
                </div>
            </div>
        </div>

        <div class="surface-card p-6">
            <div class="flex items-center justify-between">
                <h2 class="text-xl font-semibold text-slate-900">Son Bildirimler</h2>
                <a href="{{ route('admin.notifications.index') }}" class="btn-secondary">Tüm Bildirimler</a>
            </div>
            <div class="mt-6 grid gap-4 lg:grid-cols-2">
                @forelse ($metrics['recent_notifications'] as $notification)
                    <div class="soft-card p-5">
                        <div class="flex items-center justify-between gap-4">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $notification->template }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ $notification->recipient }}</p>
                            </div>
                            <span class="badge-chip">{{ $notification->status->label() }}</span>
                        </div>
                        <p class="mt-3 text-sm text-slate-500">{{ $notification->user?->name ?? 'Sistem' }} • {{ $notification->created_at?->format('d.m.Y H:i') }}</p>
                    </div>
                @empty
                    <div class="soft-card p-5 text-sm text-slate-500">Henüz bildirim kaydı oluşmadı.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
