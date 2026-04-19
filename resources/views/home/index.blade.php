@extends('layouts.site')

@section('title', 'Otobüs Bileti Satış Sitesi')

@section('content')
    <section class="container-shell">
        <div class="hero-panel px-6 py-10 sm:px-10 lg:px-12">
            <div class="grid gap-10 lg:grid-cols-[1.1fr_0.9fr]">
                <div class="space-y-6">
                    <span class="badge-chip border-white/20 bg-white/10 text-white">Türkiye Geneli Online Biletleme</span>
                    <div class="space-y-4">
                        <h1 class="max-w-2xl text-4xl font-semibold leading-tight sm:text-5xl">
                            Güven veren arayüz, gerçekçi seferler ve kurallı koltuk seçimi tek platformda.
                        </h1>
                        <p class="max-w-xl text-sm leading-7 text-cyan-50/90 sm:text-base">
                            Şehrini seç, tarihi belirle, firmaları karşılaştır ve birkaç adımda biletini oluştur.
                        </p>
                    </div>

                    <div class="grid gap-4 sm:grid-cols-3">
                        <div class="rounded-3xl border border-white/15 bg-white/10 p-5">
                            <p class="text-sm text-cyan-100">Popüler Hat</p>
                            <p class="mt-2 text-xl font-semibold">İstanbul - Ankara</p>
                        </div>
                        <div class="rounded-3xl border border-white/15 bg-white/10 p-5">
                            <p class="text-sm text-cyan-100">Koltuk Düzeni</p>
                            <p class="mt-2 text-xl font-semibold">2+1 / 2+2</p>
                        </div>
                        <div class="rounded-3xl border border-white/15 bg-white/10 p-5">
                            <p class="text-sm text-cyan-100">Ödeme Akışı</p>
                            <p class="mt-2 text-xl font-semibold">Demo / Hızlı</p>
                        </div>
                    </div>
                </div>

                <div class="surface-card bg-white/95 p-6 text-slate-900 sm:p-8">
                    <div class="flex items-center justify-between">
                        <div>
                            <p class="text-sm font-semibold uppercase tracking-[0.22em] text-cyan-700">Sefer Ara</p>
                            <h2 class="mt-2 text-2xl font-semibold">Yolculuğunu planla</h2>
                        </div>
                        <span class="badge-chip">Anında listeleme</span>
                    </div>

                    <form method="GET" action="{{ route('trips.index') }}" class="mt-8 space-y-5">
                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label class="field-label" for="origin_city_id">Nereden</label>
                                <select id="origin_city_id" name="origin_city_id" class="field-select" required>
                                    <option value="">Şehir seçin</option>
                                    @foreach ($cities as $city)
                                        <option value="{{ $city->id }}">{{ $city->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div>
                                <label class="field-label" for="destination_city_id">Nereye</label>
                                <select id="destination_city_id" name="destination_city_id" class="field-select" required>
                                    <option value="">Şehir seçin</option>
                                    @foreach ($cities as $city)
                                        <option value="{{ $city->id }}">{{ $city->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <div class="grid gap-5 sm:grid-cols-2">
                            <div>
                                <label class="field-label" for="travel_date">Gidiş Tarihi</label>
                                <input id="travel_date" type="date" name="travel_date" value="{{ now()->addDay()->toDateString() }}" class="field-input" min="{{ now()->toDateString() }}" required>
                            </div>

                            <div>
                                <label class="field-label" for="passenger_count">Yolcu Sayısı</label>
                                <select id="passenger_count" name="passenger_count" class="field-select" required>
                                    @foreach (range(1, 4) as $count)
                                        <option value="{{ $count }}">{{ $count }} Yolcu</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <button type="submit" class="btn-primary w-full">Sefer Ara</button>
                    </form>
                </div>
            </div>
        </div>
    </section>

    <section class="container-shell mt-12 grid gap-6 lg:grid-cols-[1.15fr_0.85fr]">
        <div class="surface-card p-6 sm:p-8">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="section-heading">Popüler Rotalar</h2>
                    <p class="section-copy">Sık tercih edilen şehirler arası hatlara tek tıkla ulaşın.</p>
                </div>
                <span class="badge-chip">Hızlı Geçiş</span>
            </div>

            <div class="mt-8 grid gap-4 sm:grid-cols-2">
                @forelse ($popularRoutes as $route)
                    <a
                        href="{{ route('trips.index', ['origin_city_id' => $route->origin_city_id, 'destination_city_id' => $route->destination_city_id, 'travel_date' => now()->addDay()->toDateString(), 'passenger_count' => 1]) }}"
                        class="soft-card block p-5 transition hover:-translate-y-1 hover:border-cyan-200"
                    >
                        <p class="text-xs font-semibold uppercase tracking-[0.2em] text-cyan-700">Popüler Hat</p>
                        <p class="mt-3 text-lg font-semibold text-slate-900">{{ $route->originCity?->name }} - {{ $route->destinationCity?->name }}</p>
                        <p class="mt-2 text-sm text-slate-500">{{ $route->search_count }} kez favorilere eklendi.</p>
                    </a>
                @empty
                    <div class="soft-card p-5 text-sm text-slate-500">Favori rota verileri ilk rezervasyonlarla birlikte burada listelenecek.</div>
                @endforelse
            </div>
        </div>

        <div class="space-y-6">
            <div class="surface-card p-6">
                <h2 class="text-xl font-semibold text-slate-900">Popüler Firmalar</h2>
                <div class="mt-5 space-y-3">
                    @foreach ($featuredCompanies as $company)
                        <div class="soft-card flex items-center justify-between px-4 py-4">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $company->name }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ collect($company->service_badges)->take(3)->implode(' • ') }}</p>
                            </div>
                            <div class="rounded-2xl px-3 py-2 text-sm font-semibold text-white" style="background-color: {{ $company->theme_color }}">
                                {{ number_format($company->rating, 1, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="surface-card p-6">
                <h2 class="text-xl font-semibold text-slate-900">Kampanya Alanı</h2>
                <div class="mt-5 rounded-[1.75rem] bg-[linear-gradient(135deg,#10233d,#0f766e)] p-6 text-white">
                    <p class="text-sm font-semibold uppercase tracking-[0.24em] text-cyan-100">Avantaj Kartı</p>
                    <p class="mt-3 text-2xl font-semibold">%15'e varan demo indirim fırsatları</p>
                    <p class="mt-3 text-sm leading-6 text-cyan-50/90">Seçili hatlarda gece seferleri ve hafta içi yolculuklarda kampanya banner alanı hazır.</p>
                </div>
            </div>
        </div>
    </section>
@endsection
