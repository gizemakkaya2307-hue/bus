<x-guest-layout>
    <div class="space-y-6">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.22em] text-cyan-700">Yeni Hesap</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Dakikalar içinde kayıt olun</h1>
            <p class="mt-3 text-sm leading-6 text-slate-500">
                Hesabınızı oluşturun, biletlerinizi saklayın ve favori rotalarınıza hızlı erişin.
            </p>
        </div>

        @if ($errors->any() && ! $errors->has('first_name') && ! $errors->has('last_name') && ! $errors->has('email') && ! $errors->has('phone') && ! $errors->has('password'))
            <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
                {{ $errors->first() }}
            </div>
        @endif

        <form id="register-form" method="POST" action="{{ route('register') }}" class="space-y-5" novalidate>
            @csrf

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="first_name" value="Ad" />
                    <x-text-input id="first_name" class="mt-1 block w-full" type="text" name="first_name" :value="old('first_name')" required autofocus autocomplete="given-name" />
                    <x-input-error :messages="$errors->get('first_name')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="last_name" value="Soyad" />
                    <x-text-input id="last_name" class="mt-1 block w-full" type="text" name="last_name" :value="old('last_name')" required autocomplete="family-name" />
                    <x-input-error :messages="$errors->get('last_name')" class="mt-2" />
                </div>
            </div>

            <div>
                <x-input-label for="email" value="E-posta" />
                <x-text-input id="email" class="mt-1 block w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2" />
            </div>

            <div>
                <x-input-label for="phone" value="Telefon" />
                <x-text-input id="phone" class="mt-1 block w-full" type="tel" name="phone" :value="old('phone')" required autocomplete="tel" placeholder="05xx xxx xx xx" data-phone />
                <x-input-error :messages="$errors->get('phone')" class="mt-2" />
            </div>

            <div class="grid gap-4 sm:grid-cols-2">
                <div>
                    <x-input-label for="password" value="Şifre" />
                    <x-text-input id="password" class="mt-1 block w-full" type="password" name="password" required autocomplete="new-password" data-password />
                    <div class="mt-2 h-2 w-full rounded-full bg-slate-200">
                        <div id="strength-bar" class="h-full rounded-full bg-slate-400 transition-all duration-300" style="width: 0%; background: linear-gradient(to right, red, orange, yellow, green);"></div>
                    </div>
                    <div id="strength-text" class="mt-1 text-xs font-semibold text-slate-600">Zayıf</div>
                    <x-input-error :messages="$errors->get('password')" class="mt-2" />
                    <p class="mt-2 text-xs leading-5 text-slate-500">
                        En az 8 karakter, büyük/küçük harf ve rakam içermelidir.
                    </p>
                </div>

                <div>
                    <x-input-label for="password_confirmation" value="Şifre Tekrar" />
                    <x-text-input id="password_confirmation" class="mt-1 block w-full" type="password" name="password_confirmation" required autocomplete="new-password" />
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
                </div>
            </div>

            <div class="rounded-2xl border border-cyan-100 bg-cyan-50 px-4 py-3 text-sm text-cyan-900">
                <p class="font-semibold">Hesabınız hemen açılmaz.</p>
                <p class="mt-1 leading-6">
                    Kayıt sonrası e-posta adresinize 6 haneli doğrulama kodu göndereceğiz. Kodu girerek hesabınızı aktifleştirebilirsiniz.
                </p>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <a class="text-sm font-medium text-cyan-700 transition hover:text-cyan-800" href="{{ route('login') }}">
                    Zaten hesabınız var mı? Giriş yapın
                </a>

                <x-primary-button id="register-submit" class="justify-center">
                    <span data-label>Kayıt Ol</span>
                    <span data-loading class="hidden">Kayıt oluşturuluyor...</span>
                </x-primary-button>
            </div>
        </form>
    </div>

    @push('scripts')
        <script>
            // Loading button
            (function () {
                const form = document.getElementById('register-form');
                const button = document.getElementById('register-submit');
                if (!form || !button) return;
                form.addEventListener('submit', function () {
                    button.setAttribute('disabled', 'disabled');
                    button.classList.add('opacity-70', 'cursor-not-allowed');
                    button.querySelector('[data-label]')?.classList.add('hidden');
                    button.querySelector('[data-loading]')?.classList.remove('hidden');
                });
            })();

            // Turkish phone mask (05xx xxx xx xx)
            const phoneInput = document.getElementById('phone');
            if (phoneInput) {
                phoneInput.addEventListener('input', (e) => {
                    let val = e.target.value.replace(/\D/g, '');
                    if (val.length >= 1 && val[0] !== '0') val = '0' + val;
                    if (val.length >= 2 && val[1] !== '5') val = val[0] + '5' + val.slice(1);
                    val = val.substring(0, 10);
                    let formatted = '';
                    if (val.length > 0) formatted += val.substring(0, 4);
                    if (val.length > 4) formatted += ' ' + val.substring(4,7);
                    if (val.length > 7) formatted += ' ' + val.substring(7,10);
                    e.target.value = formatted;
                });
                phoneInput.addEventListener('keypress', (e) => {
                    if (!/[0-9]/.test(e.key)) e.preventDefault();
                });
            }

            // Password strength indicator
            const pwInput = document.querySelector('[data-password]');
            const strengthBar = document.getElementById('strength-bar');
            const strengthText = document.getElementById('strength-text');
            if (pwInput && strengthBar && strengthText) {
                pwInput.addEventListener('input', () => {
                    const val = pwInput.value;
                    let score = 0;
                    if (val.length >= 8) score++;
                    if (/[a-z]/.test(val)) score++;
                    if (/[A-Z]/.test(val)) score++;
                    if (/\d/.test(val)) score++;
                    if (/[^a-zA-Z\d]/.test(val)) score++;
                    const percent = (score / 5) * 100;
                    strengthBar.style.width = percent + '%';
                    const texts = ['Zayıf', 'Orta', 'İyi', 'Güçlü', 'Çok Güçlü'];
                    strengthText.textContent = texts[Math.min(score, 4)];
                    const colors = ['text-red-600', 'text-orange-600', 'text-yellow-600', 'text-emerald-600'];
                    strengthText.className = `mt-1 text-xs font-semibold ${colors[Math.min(score, 4)]}`;
                });
            }

            // Confirm password match
            const pwConfirm = document.getElementById('password_confirmation');
            const pw = document.getElementById('password');
            if (pwConfirm && pw) {
                const checkMatch = () => {
                    if (pwConfirm.value.length > 0) {
                        if (pwConfirm.value === pw.value) {
                            pwConfirm.classList.remove('ring-rose-200', 'border-rose-500');
                            pwConfirm.classList.add('ring-emerald-200', 'border-emerald-500');
                        } else {
                            pwConfirm.classList.remove('ring-emerald-200', 'border-emerald-500');
                            pwConfirm.classList.add('ring-rose-200', 'border-rose-500');
                        }
                    } else {
                        pwConfirm.classList.remove('ring-emerald-200', 'ring-rose-200', 'border-emerald-500', 'border-rose-500');
                    }
                };
                pw.addEventListener('input', checkMatch);
                pwConfirm.addEventListener('input', checkMatch);
            }
        </script>
    @endpush
</x-guest-layout>
