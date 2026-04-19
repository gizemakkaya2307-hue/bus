<x-guest-layout>
    <div class="space-y-6">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.22em] text-cyan-700">Üye Girişi</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Hesabınıza giriş yapın</h1>
            <p class="mt-3 text-sm leading-6 text-slate-500">
                Biletlerinizi görüntülemek, rezervasyonları tamamlamak ve favori rotalarınızı yönetmek için oturum açın.
            </p>
        </div>

        <x-auth-session-status class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700" :status="session('status')" />

        @if ($errors->has('email'))
            <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
                {{ $errors->first('email') }}
            </div>
        @endif

        <form id="login-form" method="POST" action="{{ route('login') }}" class="space-y-5" novalidate>
            @csrf

            <div>
                <x-input-label for="email" value="E-posta" />
                <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
            </div>

            <div>
                <div class="flex items-center justify-between">
                    <x-input-label for="password" value="Şifre" />
                    @if (Route::has('password.request'))
                        <a class="text-xs font-medium text-cyan-700 transition hover:text-cyan-800" href="{{ route('password.request') }}">
                            Şifremi unuttum
                        </a>
                    @endif
                </div>
                <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2" />
            </div>

            <label class="flex items-center gap-3 text-sm text-slate-600">
                <input id="remember_me" type="checkbox" class="field-checkbox" name="remember">
                Beni hatırla
            </label>

            <x-primary-button id="login-submit" class="w-full justify-center">
                <span data-label>Giriş Yap</span>
                <span data-loading class="hidden">Giriş yapılıyor...</span>
            </x-primary-button>
        </form>

        <p class="text-sm text-slate-500">
            Henüz hesabınız yok mu?
            <a href="{{ route('register') }}" class="font-semibold text-cyan-700 transition hover:text-cyan-800">Kayıt olun</a>
        </p>
    </div>

    @push('scripts')
        <script>
            (function () {
                const form = document.getElementById('login-form');
                const button = document.getElementById('login-submit');
                if (!form || !button) return;
                form.addEventListener('submit', function () {
                    button.setAttribute('disabled', 'disabled');
                    button.classList.add('opacity-70', 'cursor-not-allowed');
                    button.querySelector('[data-label]')?.classList.add('hidden');
                    button.querySelector('[data-loading]')?.classList.remove('hidden');
                });
            })();
        </script>
    @endpush
</x-guest-layout>
