@extends('layouts.site')

@section('title', 'Bilet Detayı')

@section('content')
    @php
        $canCancel = auth()->user()->isAdmin() || ($booking->isConfirmed() && $booking->trip->departure_at->gt(now()->addHours(6)));
    @endphp

    <section class="container-shell space-y-6">
        <div class="surface-card p-6 sm:p-8">
            <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.22em] text-cyan-700">Bilet Detayı</p>
                    <h1 class="mt-2 text-3xl font-semibold text-slate-900">{{ $booking->trip->route_label }}</h1>
                    <p class="mt-2 text-sm text-slate-500">PNR: {{ $booking->pnr }} • {{ $booking->trip->company->name }}</p>
                </div>
                <div class="flex flex-wrap gap-3">
                    <a href="{{ route('tickets.index') }}" class="btn-secondary">Tüm Biletler</a>
                    @if ($canCancel && $booking->status->value !== 'cancelled')
                        <form method="POST" action="{{ route('tickets.cancel', $booking) }}">
                            @csrf
                            <button type="submit" class="btn-danger">Bileti İptal Et</button>
                        </form>
                    @endif
                </div>
            </div>
        </div>

        <div class="grid gap-6 lg:grid-cols-[1.05fr_0.95fr]">
            <div class="surface-card p-6">
                <h2 class="text-xl font-semibold text-slate-900">Yolcu Listesi</h2>
                <div class="mt-5 space-y-4">
                    @foreach ($booking->passengers as $passenger)
                        <div class="soft-card flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $passenger->full_name }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ $passenger->gender->label() }} • Koltuk {{ $passenger->seat_number }}</p>
                            </div>
                            <div class="text-sm text-slate-500">
                                <p class="font-semibold text-slate-900">{{ optional($booking->tickets->firstWhere('booking_passenger_id', $passenger->id))->ticket_number }}</p>
                                <p>{{ $passenger->phone }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="space-y-6">
                <div class="surface-card p-6">
                    <h2 class="text-xl font-semibold text-slate-900">Sefer Özeti</h2>
                    <div class="mt-5 space-y-3">
                        <div class="soft-card flex items-center justify-between px-4 py-4"><span>Kalkış</span><span class="font-semibold text-slate-900">{{ $booking->trip->originCity->name }}</span></div>
                        <div class="soft-card flex items-center justify-between px-4 py-4"><span>Varış</span><span class="font-semibold text-slate-900">{{ $booking->trip->destinationCity->name }}</span></div>
                        <div class="soft-card flex items-center justify-between px-4 py-4"><span>Tarih / Saat</span><span class="font-semibold text-slate-900">{{ $booking->trip->departure_at->format('d.m.Y H:i') }}</span></div>
                        <div class="soft-card flex items-center justify-between px-4 py-4"><span>Ödeme Durumu</span><span class="font-semibold text-slate-900">{{ $booking->payment?->status?->label() }}</span></div>
                        <div class="soft-card flex items-center justify-between px-4 py-4"><span>Toplam</span><span class="font-semibold text-slate-900">{{ number_format($booking->total_amount, 0, ',', '.') }} TL</span></div>
                    </div>
                </div>

                <div class="surface-card p-6">
                    <h2 class="text-xl font-semibold text-slate-900">İptal Bilgisi</h2>
                    <p class="mt-3 text-sm leading-6 text-slate-500">
                        Kullanıcı iptali yalnızca sefer saatine 6 saatten fazla varsa mümkündür. Admin panelinden gerekli durumlarda rezervasyon iptali yapılabilir.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
