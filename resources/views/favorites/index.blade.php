@extends('layouts.site')

@section('title', 'Favori Rotalar')

@section('content')
    <section class="container-shell space-y-6">
        <div class="surface-card p-6 sm:p-8">
            <p class="text-sm font-semibold uppercase tracking-[0.22em] text-cyan-700">Favori Rotalar</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Sık kullandığınız hatlara hızlı erişin</h1>
        </div>

        <div class="grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($favoriteRoutes as $favoriteRoute)
                <div class="surface-card p-6">
                    <p class="text-sm font-semibold text-cyan-700">{{ $favoriteRoute->label ?: 'Favori Hat' }}</p>
                    <h2 class="mt-3 text-2xl font-semibold text-slate-900">{{ $favoriteRoute->originCity->name }} - {{ $favoriteRoute->destinationCity->name }}</h2>
                    <p class="mt-2 text-sm text-slate-500">{{ $favoriteRoute->search_count }} kez kullanıldı</p>
                    <div class="mt-6 flex flex-wrap gap-3">
                        <a href="{{ route('trips.index', ['origin_city_id' => $favoriteRoute->origin_city_id, 'destination_city_id' => $favoriteRoute->destination_city_id, 'travel_date' => now()->addDay()->toDateString(), 'passenger_count' => 1]) }}" class="btn-primary">Sefer Ara</a>
                        <form method="POST" action="{{ route('favorites.destroy', $favoriteRoute) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-secondary">Kaldır</button>
                        </form>
                    </div>
                </div>
            @empty
                <div class="surface-card p-8 text-sm text-slate-500">Henüz favori rota kaydınız bulunmuyor.</div>
            @endforelse
        </div>
    </section>
@endsection
