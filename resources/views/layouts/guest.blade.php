<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Otobus360') }}</title>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <div class="min-h-screen">
            <div class="container-shell flex min-h-screen items-center justify-center py-12">
                <div class="grid w-full max-w-6xl gap-8 lg:grid-cols-[1.2fr_0.8fr]">
                    <div class="hero-panel hidden min-h-[540px] overflow-hidden p-10 lg:flex lg:flex-col lg:justify-between">
                        <div class="space-y-6">
                            <x-application-logo class="text-white" />
                            <div class="space-y-4">
                                <span class="badge-chip border-white/20 bg-white/10 text-white">Türkiye Geneli Biletleme</span>
                                <h1 class="max-w-xl text-4xl font-semibold leading-tight">Güven veren, hızlı ve gerçekçi otobüs bileti deneyimi.</h1>
                                <p class="max-w-lg text-sm leading-7 text-cyan-50/90">
                                    Sefer ara, koltuk seç, ödeme simülasyonunu tamamla ve PNR bilginle biletine anında ulaş.
                                </p>
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-3">
                            <div class="rounded-3xl border border-white/15 bg-white/10 p-5">
                                <p class="text-sm text-cyan-100">Canlı Rota</p>
                                <p class="mt-2 text-xl font-semibold">İstanbul - Ankara</p>
                            </div>
                            <div class="rounded-3xl border border-white/15 bg-white/10 p-5">
                                <p class="text-sm text-cyan-100">Kurallı Koltuk</p>
                                <p class="mt-2 text-xl font-semibold">2+1 / 2+2</p>
                            </div>
                            <div class="rounded-3xl border border-white/15 bg-white/10 p-5">
                                <p class="text-sm text-cyan-100">Demo Ödeme</p>
                                <p class="mt-2 text-xl font-semibold">Anında PNR</p>
                            </div>
                        </div>
                    </div>

                    <div class="surface-card w-full overflow-hidden p-6 sm:p-8">
                        <div class="mb-8 flex items-center justify-between">
                            <a href="{{ route('home') }}">
                                <x-application-logo class="text-[var(--brand-900)]" />
                            </a>
                            <a href="{{ route('home') }}" class="text-sm font-medium text-slate-500 transition hover:text-slate-900">Ana Sayfa</a>
                        </div>

                        {{ $slot }}
                    </div>
                </div>
            </div>
        </div>
        @stack('scripts')
    </body>
</html>
