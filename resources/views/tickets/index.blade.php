@extends('layouts.site')

@section('title', 'Biletlerim')

@section('content')
    <section class="container-shell space-y-10">
        <div class="surface-card p-6 sm:p-8">
            <p class="text-sm font-semibold uppercase tracking-[0.22em] text-cyan-700">Biletlerim</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Yaklaşan ve geçmiş tüm yolculuklarınızı yönetin</h1>
        </div>

        <div>
            <div class="flex items-center justify-between">
                <h2 class="section-heading">Yaklaşan Yolculuklar</h2>
                <span class="badge-chip">{{ $upcomingBookings->count() }} kayıt</span>
            </div>
            <div class="mt-6 space-y-4">
                @forelse ($upcomingBookings as $booking)
                    <div class="surface-card p-6">
                        <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                            <div>
                                <p class="text-sm font-semibold text-cyan-700">{{ $booking->trip->company->name }}</p>
                                <h3 class="mt-2 text-2xl font-semibold text-slate-900">{{ $booking->trip->route_label }}</h3>
                                <p class="mt-2 text-sm text-slate-500">{{ $booking->trip->departure_at->translatedFormat('d F Y, H:i') }} • PNR: {{ $booking->pnr }}</p>
                            </div>
                            <a href="{{ route('tickets.show', $booking) }}" class="btn-primary">Bilet Detayı</a>
                        </div>
                    </div>
                @empty
                    <div class="surface-card p-8 text-sm text-slate-500">Yaklaşan bir yolculuğunuz bulunmuyor.</div>
                @endforelse
            </div>
        </div>

        <div>
            <div class="flex items-center justify-between">
                <h2 class="section-heading">Geçmiş Yolculuklar</h2>
                <span class="badge-chip">{{ $pastBookings->count() }} kayıt</span>
            </div>
            <div class="mt-6 space-y-4">
                @forelse ($pastBookings as $booking)
                    <div class="surface-card p-6">
                        <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                            <div>
                                <p class="text-sm font-semibold text-slate-600">{{ $booking->trip->company->name }}</p>
                                <h3 class="mt-2 text-2xl font-semibold text-slate-900">{{ $booking->trip->route_label }}</h3>
                                <p class="mt-2 text-sm text-slate-500">{{ $booking->trip->departure_at->translatedFormat('d F Y, H:i') }} • PNR: {{ $booking->pnr }}</p>
                            </div>
                            <a href="{{ route('tickets.show', $booking) }}" class="btn-secondary">Detay Gör</a>
                        </div>
                    </div>
                @empty
                    <div class="surface-card p-8 text-sm text-slate-500">Geçmiş bilet kaydınız bulunmuyor.</div>
                @endforelse
            </div>
        </div>
    </section>
@endsection
