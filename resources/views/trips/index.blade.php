@extends('layouts.site')

@section('title', 'Sefer Sonuçları')

@section('content')
    <section class="container-shell grid gap-6 lg:grid-cols-[320px_1fr]">
        <aside class="surface-card h-fit p-6">
            <h1 class="text-xl font-semibold text-slate-900">Filtreler</h1>
            <form method="GET" action="{{ route('trips.index') }}" class="mt-6 space-y-5">
                <div>
                    <label class="field-label" for="origin_city_id">Nereden</label>
                    <select id="origin_city_id" name="origin_city_id" class="field-select" required>
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}" @selected(($filters['origin_city_id'] ?? null) == $city->id)>{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="field-label" for="destination_city_id">Nereye</label>
                    <select id="destination_city_id" name="destination_city_id" class="field-select" required>
                        @foreach ($cities as $city)
                            <option value="{{ $city->id }}" @selected(($filters['destination_city_id'] ?? null) == $city->id)>{{ $city->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="field-label" for="travel_date">Gidiş Tarihi</label>
                    <input id="travel_date" type="date" name="travel_date" class="field-input" value="{{ $filters['travel_date'] }}" min="{{ now()->toDateString() }}" required>
                </div>

                <div>
                    <label class="field-label" for="passenger_count">Yolcu Sayısı</label>
                    <select id="passenger_count" name="passenger_count" class="field-select">
                        @foreach (range(1, 4) as $count)
                            <option value="{{ $count }}" @selected(($filters['passenger_count'] ?? 1) == $count)>{{ $count }} Yolcu</option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="field-label" for="sort">Sıralama</label>
                    <select id="sort" name="sort" class="field-select">
                        <option value="earliest" @selected(($filters['sort'] ?? 'earliest') === 'earliest')>En Erken</option>
                        <option value="cheapest" @selected(($filters['sort'] ?? '') === 'cheapest')>En Ucuz</option>
                        <option value="shortest" @selected(($filters['sort'] ?? '') === 'shortest')>En Kısa Süre</option>
                    </select>
                </div>

                <div>
                    <label class="field-label" for="max_price">Maksimum Fiyat</label>
                    <input id="max_price" type="number" name="max_price" class="field-input" value="{{ $filters['max_price'] ?? '' }}" placeholder="Örn. 900">
                </div>

                <div>
                    <label class="field-label">Otobüs Tipi</label>
                    <div class="space-y-2">
                        @foreach (['2+1', '2+2'] as $layout)
                            <label class="flex items-center gap-3 text-sm text-slate-600">
                                <input type="checkbox" name="layout_types[]" value="{{ $layout }}" class="field-checkbox" @checked(in_array($layout, $filters['layout_types'] ?? [], true))>
                                {{ $layout }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="field-label">Firma</label>
                    <div class="max-h-44 space-y-2 overflow-y-auto pr-2">
                        @foreach ($companies as $company)
                            <label class="flex items-center gap-3 text-sm text-slate-600">
                                <input type="checkbox" name="company_ids[]" value="{{ $company->id }}" class="field-checkbox" @checked(in_array($company->id, $filters['company_ids'] ?? [], true))>
                                {{ $company->name }}
                            </label>
                        @endforeach
                    </div>
                </div>

                <div>
                    <label class="field-label" for="time_range">Saat Aralığı</label>
                    <select id="time_range" name="time_range" class="field-select">
                        <option value="">Tümü</option>
                        <option value="06:00-12:00" @selected(($filters['time_range'] ?? '') === '06:00-12:00')>Sabah</option>
                        <option value="12:00-18:00" @selected(($filters['time_range'] ?? '') === '12:00-18:00')>Öğle</option>
                        <option value="18:00-23:59" @selected(($filters['time_range'] ?? '') === '18:00-23:59')>Akşam</option>
                    </select>
                </div>

                <button type="submit" class="btn-primary w-full">Filtreleri Uygula</button>
            </form>
        </aside>

        <div class="space-y-6">
            <div class="surface-card p-6">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold uppercase tracking-[0.22em] text-cyan-700">Sefer Sonuçları</p>
                        <h1 class="mt-2 text-3xl font-semibold text-slate-900">
                            {{ optional($cities->firstWhere('id', $filters['origin_city_id']))->name }} - {{ optional($cities->firstWhere('id', $filters['destination_city_id']))->name }}
                        </h1>
                        <p class="mt-2 text-sm text-slate-500">{{ \Carbon\Carbon::parse($filters['travel_date'])->translatedFormat('d F Y, l') }} • {{ $trips->total() }} sefer bulundu</p>
                    </div>
                    <span class="badge-chip">{{ $filters['passenger_count'] ?? 1 }} Yolcu</span>
                </div>
            </div>

            @forelse ($trips as $trip)
                <div class="surface-card p-6">
                    <div class="grid gap-6 xl:grid-cols-[1.3fr_0.8fr_0.9fr]">
                        <div class="space-y-5">
                            <div class="flex items-center gap-4">
                                <div class="flex h-14 w-14 items-center justify-center rounded-2xl text-sm font-bold text-white" style="background-color: {{ $trip->company->theme_color }}">
                                    {{ strtoupper(substr($trip->company->name, 0, 2)) }}
                                </div>
                                <div>
                                    <h2 class="text-xl font-semibold text-slate-900">{{ $trip->company->name }}</h2>
                                    <p class="mt-1 text-sm text-slate-500">{{ $trip->bus->layout_type->value }} • {{ $trip->bus->seat_capacity }} koltuk • {{ number_format($trip->company->rating, 1, ',', '.') }} puan</p>
                                </div>
                            </div>

                            <div class="grid gap-4 sm:grid-cols-3">
                                <div class="soft-card p-4">
                                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Kalkış</p>
                                    <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $trip->departure_at->format('H:i') }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $trip->originCity->name }}</p>
                                </div>
                                <div class="soft-card p-4">
                                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Süre</p>
                                    <p class="mt-2 text-2xl font-semibold text-slate-900">{{ intdiv($trip->duration_minutes, 60) }}s {{ $trip->duration_minutes % 60 }}dk</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $trip->boarding_point }}</p>
                                </div>
                                <div class="soft-card p-4">
                                    <p class="text-xs font-semibold uppercase tracking-[0.18em] text-slate-500">Varış</p>
                                    <p class="mt-2 text-2xl font-semibold text-slate-900">{{ $trip->arrival_at->format('H:i') }}</p>
                                    <p class="mt-1 text-sm text-slate-500">{{ $trip->destinationCity->name }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-4">
                            <div class="soft-card p-4">
                                <p class="text-sm font-semibold text-slate-900">Sefer Detayı</p>
                                <p class="mt-2 text-sm leading-6 text-slate-500">Kalkış: {{ $trip->boarding_point }}<br>Varış: {{ $trip->dropping_point }}</p>
                            </div>
                            <div class="soft-card p-4">
                                <p class="text-sm font-semibold text-slate-900">Kalan Koltuk</p>
                                <p class="mt-2 text-3xl font-semibold text-cyan-700">{{ $trip->remaining_seats }}</p>
                            </div>
                        </div>

                        <div class="flex flex-col justify-between gap-4 rounded-[1.75rem] bg-slate-900 p-6 text-white">
                            <div>
                                <p class="text-sm text-slate-300">Başlayan Fiyat</p>
                                <p class="mt-2 text-4xl font-semibold">{{ number_format($trip->price, 0, ',', '.') }} <span class="text-lg font-medium">TL</span></p>
                            </div>
                            <div class="space-y-3">
                                <a href="{{ route('trips.show', $trip) }}" class="btn-secondary w-full !border-slate-700 !bg-white/10 !text-white hover:!bg-white/15">Sefer Detayı</a>
                                @auth
                                    <a href="{{ route('bookings.seats', $trip) }}" class="btn-primary w-full !bg-cyan-500 hover:!bg-cyan-600">Koltuk Seç</a>
                                    <form method="POST" action="{{ route('favorites.store') }}">
                                        @csrf
                                        <input type="hidden" name="origin_city_id" value="{{ $trip->origin_city_id }}">
                                        <input type="hidden" name="destination_city_id" value="{{ $trip->destination_city_id }}">
                                        <input type="hidden" name="label" value="{{ $trip->route_label }}">
                                        <button type="submit" class="w-full rounded-2xl border border-white/15 px-4 py-3 text-sm font-semibold text-cyan-100 transition hover:bg-white/10">Favorilere Ekle</button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="btn-primary w-full !bg-cyan-500 hover:!bg-cyan-600">Giriş Yaparak Devam Et</a>
                                @endauth
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="surface-card p-10 text-center">
                    <h2 class="text-2xl font-semibold text-slate-900">Bu kriterlere uygun sefer bulunamadı.</h2>
                    <p class="mt-3 text-sm text-slate-500">Farklı tarih, firma veya fiyat aralığıyla tekrar deneyebilirsiniz.</p>
                </div>
            @endforelse

            {{ $trips->links() }}
        </div>
    </section>
@endsection
