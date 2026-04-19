@extends('layouts.admin')

@section('title', 'Kullanıcı Detayı')

@section('content')
    <div class="space-y-6">
        <div class="surface-card p-6 sm:p-8">
            <h1 class="text-3xl font-semibold text-slate-900">{{ $user->name }}</h1>
            <p class="mt-2 text-sm text-slate-500">{{ $user->email }} • {{ $user->role_name }} • {{ $user->status->label() }}</p>
        </div>

        <div class="grid gap-6 lg:grid-cols-3">
            <div class="surface-card p-6">
                <p class="text-sm text-slate-500">Telefon</p>
                <p class="mt-2 font-semibold text-slate-900">{{ $user->phone ?: 'Belirtilmedi' }}</p>
            </div>
            <div class="surface-card p-6">
                <p class="text-sm text-slate-500">Son Giriş</p>
                <p class="mt-2 font-semibold text-slate-900">{{ $user->last_login_at?->format('d.m.Y H:i') ?? 'Henüz yok' }}</p>
            </div>
            <div class="surface-card p-6">
                <p class="text-sm text-slate-500">Aktivasyon</p>
                <p class="mt-2 font-semibold text-slate-900">{{ $user->activation_completed_at?->format('d.m.Y H:i') ?? 'Bekliyor' }}</p>
            </div>
        </div>

        <div class="surface-card p-6">
            <h2 class="text-xl font-semibold text-slate-900">Rezervasyon Geçmişi</h2>
            <div class="mt-5 space-y-4">
                @forelse ($user->bookings as $booking)
                    <div class="soft-card flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="font-semibold text-slate-900">{{ $booking->trip?->route_label }}</p>
                            <p class="mt-1 text-sm text-slate-500">{{ $booking->trip?->company?->name }} • {{ $booking->pnr }}</p>
                        </div>
                        <span class="badge-chip">{{ $booking->status->label() }}</span>
                    </div>
                @empty
                    <div class="soft-card p-5 text-sm text-slate-500">Bu kullanıcıya ait rezervasyon bulunmuyor.</div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
