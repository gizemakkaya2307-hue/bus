@extends('layouts.site')

@section('title', 'Bilet Başarıyla Oluşturuldu')

@section('content')
    <section class="container-shell">
        <div class="surface-card overflow-hidden">
            <div class="grid gap-0 lg:grid-cols-[1fr_360px]">
                <div class="p-8 sm:p-10">
                    <span class="badge-chip !border-emerald-100 !bg-emerald-50 !text-emerald-700">Rezervasyon Onaylandı</span>
                    <h1 class="mt-5 text-4xl font-semibold text-slate-900">Biletiniz başarıyla oluşturuldu.</h1>
                    <p class="mt-3 text-sm leading-7 text-slate-500">PNR numaranız ve yolcu detaylarınız aşağıda yer alıyor. Aynı bilgilere Biletlerim sayfasından da ulaşabilirsiniz.</p>

                    <div class="mt-8 grid gap-4 md:grid-cols-2">
                        <div class="soft-card p-5">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">PNR</p>
                            <p class="mt-3 text-3xl font-semibold text-slate-900">{{ $booking->pnr }}</p>
                        </div>
                        <div class="soft-card p-5">
                            <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Firma</p>
                            <p class="mt-3 text-2xl font-semibold text-slate-900">{{ $booking->trip->company->name }}</p>
                        </div>
                    </div>

                    <div class="mt-8 space-y-4">
                        @foreach ($booking->passengers as $passenger)
                            <div class="soft-card flex flex-col gap-4 p-5 sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $passenger->full_name }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $booking->trip->route_label }} • {{ $booking->trip->departure_at->format('d.m.Y H:i') }}</p>
                                </div>
                                <div class="text-sm text-slate-500">
                                    <p>Koltuk: <span class="font-semibold text-slate-900">{{ $passenger->seat_number }}</span></p>
                                    <p>Ticket: <span class="font-semibold text-slate-900">{{ optional($booking->tickets->firstWhere('booking_passenger_id', $passenger->id))->ticket_number }}</span></p>
                                </div>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-8 flex flex-wrap gap-3">
                        <a href="{{ route('tickets.index') }}" class="btn-primary">Biletlerim</a>
                        <a href="{{ route('home') }}" class="btn-secondary">Yeni Sefer Ara</a>
                    </div>
                </div>

                <div class="bg-[linear-gradient(180deg,#10233d,#0f4c81)] p-8 text-white">
                    <p class="text-sm font-semibold uppercase tracking-[0.22em] text-cyan-100">QR Benzeri Alan</p>
                    <div class="mt-6 rounded-[2rem] bg-white p-6 text-slate-900">
                        <div class="grid grid-cols-6 gap-2">
                            @foreach (range(1, 36) as $pixel)
                                <div class="aspect-square rounded-sm {{ $pixel % 2 === 0 ? 'bg-slate-900' : 'bg-slate-200' }}"></div>
                            @endforeach
                        </div>
                    </div>
                    <p class="mt-6 text-sm leading-6 text-cyan-100/90">
                        Bilet detayı, firma bilgisi ve PNR doğrulaması bu rezervasyon için başarıyla kaydedildi.
                    </p>
                </div>
            </div>
        </div>
    </section>
@endsection
