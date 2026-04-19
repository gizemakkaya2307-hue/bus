<x-guest-layout>
    <div class="space-y-6">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.22em] text-cyan-700">Şifre Doğrulama</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">İşleme devam etmek için şifrenizi doğrulayın</h1>
            <p class="mt-3 text-sm leading-6 text-slate-500">Güvenlik gereği bu işlemden önce mevcut şifrenizi yeniden girmeniz gerekiyor.</p>
        </div>

        <form method="POST" action="{{ route('password.confirm') }}" class="space-y-5">
            @csrf

            <div>
                <x-input-label for="password" value="Şifre" />
                <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <x-primary-button class="w-full justify-center">Doğrula</x-primary-button>
        </form>
    </div>
</x-guest-layout>
