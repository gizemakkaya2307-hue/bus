<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>{{ trim($__env->yieldContent('title', 'Yönetim Paneli').' | '.config('app.name', 'Otobus360')) }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="admin-shell">
        <div class="grid min-h-screen lg:grid-cols-[280px_1fr]">
            <aside class="border-r border-white/80 bg-slate-950 px-6 py-8 text-white">
                <a href="{{ route('admin.dashboard') }}" class="block text-white">
                    <x-application-logo class="text-white" />
                </a>

                <div class="mt-10 space-y-2">
                    <a href="{{ route('admin.dashboard') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/10">Dashboard</a>
                    <a href="{{ route('admin.cities.index') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/10">Şehirler</a>
                    <a href="{{ route('admin.companies.index') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/10">Firmalar</a>
                    <a href="{{ route('admin.buses.index') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/10">Otobüsler</a>
                    <a href="{{ route('admin.trips.index') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/10">Seferler</a>
                    <a href="{{ route('admin.bookings.index') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/10">Rezervasyonlar</a>
                    <a href="{{ route('admin.users.index') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/10">Kullanıcılar</a>
                    <a href="{{ route('admin.outbox.index') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/10">Outbox</a>
                    <a href="{{ route('admin.notifications.index') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/10">Bildirim Logları</a>
                    <a href="{{ route('admin.audits.index') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-200 transition hover:bg-white/10">Audit Logları</a>
                </div>

                <div class="mt-10 rounded-3xl border border-white/10 bg-white/5 p-5 text-sm text-slate-300">
                    <p class="font-semibold text-white">{{ auth()->user()->name }}</p>
                    <p class="mt-1">{{ auth()->user()->email }}</p>
                    <div class="mt-4 flex gap-3">
                        <a href="{{ route('home') }}" class="btn-secondary !bg-white !text-slate-900">Siteye Dön</a>
                    </div>
                </div>
            </aside>

            <main class="px-4 py-6 sm:px-8">
                @if (session('status'))
                    <div class="mb-6 rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div class="mb-6 rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                        {{ $errors->first() }}
                    </div>
                @endif

                @yield('content')
            </main>
        </div>
    </body>
</html>
