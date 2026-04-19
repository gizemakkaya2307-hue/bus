<x-app-layout>
    <x-slot name="header">
        <div class="surface-card p-6 sm:p-8">
            <p class="text-sm font-semibold uppercase tracking-[0.22em] text-cyan-700">Profilim</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Hesap bilgileri ve kişisel özet</h1>
        </div>
    </x-slot>

    <div class="container-shell space-y-6">
        <div class="grid gap-6 lg:grid-cols-[0.95fr_1.05fr]">
            <div class="space-y-6">
                <div class="surface-card p-6 sm:p-8">
                    @include('profile.partials.update-profile-information-form')
                </div>

                <div class="surface-card p-6 sm:p-8">
                    @include('profile.partials.update-password-form')
                </div>

                <div class="surface-card p-6 sm:p-8">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>

            <div class="space-y-6">
                <div class="surface-card p-6">
                    <h2 class="text-xl font-semibold text-slate-900">Son Rezervasyonlar</h2>
                    <div class="mt-5 space-y-3">
                        @forelse ($recentBookings as $booking)
                            <div class="soft-card p-4">
                                <p class="font-semibold text-slate-900">{{ $booking->trip->route_label }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ $booking->trip->company->name }} • {{ $booking->trip->departure_at->format('d.m.Y H:i') }}</p>
                            </div>
                        @empty
                            <div class="soft-card p-4 text-sm text-slate-500">Henüz rezervasyon kaydınız bulunmuyor.</div>
                        @endforelse
                    </div>
                </div>

                <div class="surface-card p-6">
                    <h2 class="text-xl font-semibold text-slate-900">Favori Rotalar</h2>
                    <div class="mt-5 space-y-3">
                        @forelse ($favoriteRoutes as $route)
                            <div class="soft-card p-4">
                                <p class="font-semibold text-slate-900">{{ $route->originCity?->name }} - {{ $route->destinationCity?->name }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ $route->label ?: 'Hızlı rota erişimi' }}</p>
                            </div>
                        @empty
                            <div class="soft-card p-4 text-sm text-slate-500">Henüz favori rota eklemediniz.</div>
                        @endforelse
                    </div>
                </div>

                <div class="surface-card p-6">
                    <h2 class="text-xl font-semibold text-slate-900">Son Aramalar</h2>
                    <div class="mt-5 space-y-3">
                        @forelse ($recentSearches as $search)
                            <div class="soft-card p-4">
                                <p class="font-semibold text-slate-900">{{ $search->originCity?->name }} - {{ $search->destinationCity?->name }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ optional($search->travel_date)->format('d.m.Y') }} • {{ $search->passenger_count }} yolcu</p>
                            </div>
                        @empty
                            <div class="soft-card p-4 text-sm text-slate-500">Henüz son arama kaydınız bulunmuyor.</div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
