<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>@yield('title', config('app.name', 'Otobus360'))</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="min-h-screen">
            <header class="sticky top-0 z-40 border-b border-white/60 bg-white/85 backdrop-blur-xl">
                <div class="container-shell flex h-20 items-center justify-between">
                    <a href="{{ route('home') }}" class="text-[var(--brand-900)]">
                        <x-application-logo class="text-[var(--brand-900)]" />
                    </a>

                    <nav class="hidden items-center gap-3 lg:flex">
                        <a href="{{ route('home') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100">Ana Sayfa</a>
                        <a href="{{ route('pnr.form') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100">PNR Sorgula</a>
                        @auth
                            <a href="{{ route('tickets.index') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100">Biletlerim</a>
                            <a href="{{ route('favorites.index') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 hover:bg-slate-100">Favori Rotalar</a>
                            @if (auth()->user()->isAdmin())
                                <a href="{{ route('admin.dashboard') }}" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white hover:bg-[var(--brand-900)]">Yönetim Paneli</a>
                            @endif
                        @endauth
                    </nav>

                    <div class="hidden items-center gap-3 lg:flex">
                        @auth
                            <a href="{{ route('profile.edit') }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 hover:border-cyan-200 hover:bg-cyan-50">
                                {{ auth()->user()->name }}
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="btn-secondary px-4 py-2">Çıkış Yap</button>
                            </form>
                        @else
                            <a href="{{ route('login') }}" class="btn-secondary px-4 py-2">Giriş Yap</a>
                            <a href="{{ route('register') }}" class="btn-primary px-4 py-2">Kayıt Ol</a>
                        @endauth
                    </div>
                </div>
            </header>

            <main class="pb-16 pt-8">
                @if (session('status'))
                    <div class="container-shell mb-6">
                        <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm font-medium text-emerald-700">
                            {{ session('status') }}
                        </div>
                    </div>
                @endif

                @if ($errors->any())
                    <div class="container-shell mb-6">
                        <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700">
                            {{ $errors->first() }}
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="border-t border-white/70 bg-white/85 py-10">
                <div class="container-shell flex flex-col gap-6 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-900">Otobus360</p>
                        <p class="mt-2 text-sm text-slate-500">Türkiye genelinde otobüs bileti arama, koltuk seçimi ve PNR sorgulama deneyimi.</p>
                    </div>
                    <div class="flex flex-wrap gap-3 text-sm text-slate-500">
                        <span class="badge-chip">7/24 Destek</span>
                        <span class="badge-chip">Demo Ödeme</span>
                        <span class="badge-chip">Kurallı Koltuk Seçimi</span>
                    </div>
                </div>
            </footer>
        </div>

        @stack('scripts')
    </body>
</html>
