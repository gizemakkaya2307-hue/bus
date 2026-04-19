<x-guest-layout>
    <div class="space-y-6">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.22em] text-cyan-700">Şifre Sıfırlama</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Şifre yenileme bağlantısı alın</h1>
            <p class="mt-3 text-sm leading-6 text-slate-500">E-posta adresinizi girin, size yeni şifre oluşturmanız için güvenli bir bağlantı gönderelim.</p>
        </div>

        <x-auth-session-status class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700" :status="session('status')" />

        <form method="POST" action="{{ route('password.email') }}" class="space-y-5">
            @csrf
            <div>
                <x-input-label for="email" value="E-posta" />
                <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <x-primary-button class="w-full justify-center">Sıfırlama Bağlantısı Gönder</x-primary-button>
        </form>
    </div>
</x-guest-layout>
