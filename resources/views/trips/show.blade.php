@extends('layouts.site')

@section('title', $trip->company->name.' Sefer Detayı')

@section('content')
    <section class="container-shell space-y-6">
        <div class="surface-card p-6 sm:p-8">
            <div class="flex flex-col gap-6 lg:flex-row lg:items-start lg:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.22em] text-cyan-700">Sefer Detayı</p>
                    <h1 class="mt-3 text-3xl font-semibold text-slate-900">{{ $trip->company->name }} • {{ $trip->route_label }}</h1>
                    <p class="mt-2 text-sm text-slate-500">{{ $trip->departure_at->translatedFormat('d F Y, l H:i') }} • {{ $trip->bus->layout_type->value }} otobüs tipi</p>
                </div>

                @auth
                    <a href="{{ route('bookings.seats', $trip) }}" class="btn-primary">Koltuk Seç</a>
                @endauth
            </div>

            <div class="mt-8 grid gap-4 md:grid-cols-4">
                <div class="soft-card p-5">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Kalkış</p>
                    <p class="mt-3 text-2xl font-semibold text-slate-900">{{ $trip->departure_at->format('H:i') }}</p>
                    <p class="mt-2 text-sm text-slate-500">{{ $trip->originCity->name }}</p>
                </div>
                <div class="soft-card p-5">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Varış</p>
                    <p class="mt-3 text-2xl font-semibold text-slate-900">{{ $trip->arrival_at->format('H:i') }}</p>
                    <p class="mt-2 text-sm text-slate-500">{{ $trip->destinationCity->name }}</p>
                </div>
                <div class="soft-card p-5">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Süre</p>
                    <p class="mt-3 text-2xl font-semibold text-slate-900">{{ intdiv($trip->duration_minutes, 60) }}s {{ $trip->duration_minutes % 60 }}dk</p>
                    <p class="mt-2 text-sm text-slate-500">{{ $trip->boarding_point }}</p>
                </div>
                <div class="soft-card p-5">
                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Fiyat</p>
                    <p class="mt-3 text-2xl font-semibold text-slate-900">{{ number_format($trip->price, 0, ',', '.') }} TL</p>
                    <p class="mt-2 text-sm text-slate-500">{{ $trip->remaining_seats }} koltuk müsait</p>
                </div>
            </div>
        </div>

        <div class="surface-card p-6 sm:p-8">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-900">Koltuk Önizleme</h2>
                    <p class="mt-2 text-sm text-slate-500">Dolu, beklemede ve satışa açık koltukların genel görünümü.</p>
                </div>
                <span class="badge-chip">{{ $trip->bus->layout_type->value }} Düzen</span>
            </div>

            <div class="mt-8 overflow-x-auto">
                <div class="mx-auto min-w-[420px] max-w-2xl rounded-[2rem] border border-slate-200 bg-slate-50 px-6 py-8">
                    <div class="mx-auto mb-8 flex h-16 w-28 items-center justify-center rounded-3xl bg-slate-900 text-sm font-semibold text-white">Şoför</div>
                    <div class="space-y-4">
                        @foreach ($seatMap as $row)
                            <div class="flex items-center justify-center gap-4">
                                <div class="flex gap-3">
                                    @foreach (array_slice($row, 0, 2) as $seat)
                                        <div class="seat-tile {{ $seat['status'] === 'sold' ? ($seat['occupant_gender'] === 'female' ? 'seat-female' : 'seat-male') : ($seat['status'] === 'held' ? 'seat-held' : 'seat-available') }}">
                                            {{ $seat['seat_number'] }}
                                        </div>
                                    @endforeach
                                </div>
                                <div class="h-px w-10 bg-slate-200"></div>
                                <div class="flex gap-3">
                                    @foreach (array_slice($row, 2) as $seat)
                                        <div class="seat-tile {{ $seat['status'] === 'sold' ? ($seat['occupant_gender'] === 'female' ? 'seat-female' : 'seat-male') : ($seat['status'] === 'held' ? 'seat-held' : 'seat-available') }}">
                                            {{ $seat['seat_number'] }}
                                        </div>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
