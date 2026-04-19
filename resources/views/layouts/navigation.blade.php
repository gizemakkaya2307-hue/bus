<nav x-data="{ open: false }" class="sticky top-0 z-40 border-b border-white/60 bg-white/85 backdrop-blur-xl">
    <div class="container-shell flex h-20 items-center justify-between">
        <a href="{{ route('home') }}" class="text-[var(--brand-900)]">
            <x-application-logo class="text-[var(--brand-900)]" />
        </a>

        <div class="hidden items-center gap-3 lg:flex">
            <a href="{{ route('home') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">Ana Sayfa</a>
            <a href="{{ route('tickets.index') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">Biletlerim</a>
            <a href="{{ route('favorites.index') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">Favori Rotalar</a>
            <a href="{{ route('pnr.form') }}" class="rounded-full px-4 py-2 text-sm font-medium text-slate-600 transition hover:bg-slate-100 hover:text-slate-900">PNR Sorgula</a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="rounded-full bg-slate-900 px-4 py-2 text-sm font-semibold text-white transition hover:bg-[var(--brand-900)]">Yönetim Paneli</a>
            @endif
        </div>

        <div class="hidden items-center gap-3 lg:flex">
            <a href="{{ route('profile.edit') }}" class="rounded-full border border-slate-200 px-4 py-2 text-sm font-medium text-slate-700 transition hover:border-cyan-200 hover:bg-cyan-50">
                {{ auth()->user()->name }}
            </a>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-secondary px-4 py-2">Çıkış Yap</button>
            </form>
        </div>

        <button type="button" @click="open = ! open" class="inline-flex items-center justify-center rounded-2xl border border-slate-200 bg-white p-3 text-slate-700 lg:hidden">
            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M4 7h16M4 12h16M4 17h16" />
            </svg>
        </button>
    </div>

    <div x-show="open" x-cloak class="border-t border-slate-100 bg-white lg:hidden">
        <div class="container-shell space-y-3 py-4">
            <a href="{{ route('home') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100">Ana Sayfa</a>
            <a href="{{ route('tickets.index') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100">Biletlerim</a>
            <a href="{{ route('favorites.index') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100">Favori Rotalar</a>
            <a href="{{ route('pnr.form') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100">PNR Sorgula</a>
            <a href="{{ route('profile.edit') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100">Profilim</a>
            @if (auth()->user()->isAdmin())
                <a href="{{ route('admin.dashboard') }}" class="block rounded-2xl px-4 py-3 text-sm font-medium text-slate-700 hover:bg-slate-100">Yönetim Paneli</a>
            @endif
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="btn-secondary w-full">Çıkış Yap</button>
            </form>
        </div>
    </div>
</nav>
