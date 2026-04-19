<x-guest-layout>
    @php
        $resendCooldown = (int) config('services.otp.resend_cooldown_seconds', 60);
        $expiresMinutes = (int) config('services.otp.expires_minutes', 10);
        $displayEmail = $email ?? old('email');
    @endphp

    <div class="space-y-6">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.22em] text-cyan-700">E-posta Doğrulama</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Hesabınızı aktifleştirin</h1>
            <p class="mt-3 text-sm leading-6 text-slate-500">
                <span class="font-semibold text-slate-900">{{ $displayEmail }}</span> adresine gönderilen
                <strong>6 haneli</strong> doğrulama kodunu girin.
            </p>
        </div>

        @if (session('status'))
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700" role="status">
                {{ session('status') }}
            </div>
        @endif

        @if ($errors->has('code') || $errors->has('email'))
            <div class="rounded-2xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-700" role="alert">
                {{ $errors->first('code') ?: $errors->first('email') }}
            </div>
        @endif

        <form id="verify-form" method="POST" action="{{ route('verification.code.verify') }}" class="space-y-5" novalidate>
            @csrf
            <input type="hidden" name="email" value="{{ old('email', $displayEmail) }}">

            <div>
<x-input-label value="Doğrulama Kodu" />
                <div id="otp-fields" class="mt-2 flex items-center justify-between gap-2 sm:gap-3">
                    @for ($i = 0; $i < 6; $i++)
                        <input
                            type="text"
                            inputmode="numeric"
                            pattern="[0-9]*"
                            maxlength="1"
                            data-otp-box
                            data-index="{{ $i }}"
                            class="otp-box h-14 w-12 rounded-2xl border border-slate-200 bg-white text-center text-2xl font-semibold tracking-[0.2em] text-slate-900 shadow-sm outline-none transition-all focus:border-cyan-500 focus:ring-2 focus:ring-cyan-200 sm:h-16 sm:w-14 animate-shake"
                            autocomplete="one-time-code"
                            @if ($i === 0) autofocus @endif
                        />
                    @endfor
                </div>
                <input type="hidden" name="code" id="otp-value" value="{{ old('code') }}">
@if(isset($expires_at) && $expires_at)
                    <div id="expiry-timer" class="mt-2 rounded-xl bg-gradient-to-r from-emerald-50 to-emerald-100 p-3 text-center text-sm font-semibold text-emerald-900 shadow-sm"
                         data-expiry="{{ $expires_at->toIso8601String() }}">
                        <span>Kalan süre: </span><span id="expiry-display">{{ \Carbon\Carbon::parse($expires_at)->shortAbsoluteDiffForHumans() }}</span>
                    </div>
                @else
                    <p class="mt-3 text-xs leading-5 text-slate-500">
                        Kod <strong>{{ $expiresMinutes }} dakika</strong> boyunca geçerlidir. Göremiyorsanız istenmeyen (spam) klasörünü kontrol edin.
                    </p>
                @endif
            </div>

            <x-primary-button id="verify-submit" class="w-full justify-center" disabled>
                <span data-label>Kodu Doğrula</span>
                <span data-loading class="hidden">Doğrulanıyor...</span>
            </x-primary-button>
        </form>

        <div class="rounded-2xl border border-slate-200 bg-slate-50 px-4 py-4">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-semibold text-slate-900">Kod gelmedi mi?</p>
                    <p class="mt-1 text-xs text-slate-500">
                        <span id="resend-status">Yeniden kod isteyebilmek için <span id="resend-timer" class="font-semibold text-slate-900">{{ $resendCooldown }}</span> saniye bekleyin.</span>
                    </p>
                </div>

                <form method="POST" action="{{ route('verification.code.resend') }}" class="shrink-0">
                    @csrf
                    <input type="hidden" name="email" value="{{ old('email', $displayEmail) }}">
                    <button type="submit" id="resend-button"
                        class="inline-flex items-center justify-center rounded-2xl border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-50"
                        disabled>
                        Kodu Yeniden Gönder
                    </button>
                </form>
            </div>
        </div>

        <p class="text-sm text-slate-500">
            Hesabınız zaten aktifse
            <a href="{{ route('login') }}" class="font-semibold text-cyan-700 transition hover:text-cyan-800">giriş yapın</a>.
        </p>
    </div>

    @push('scripts')
        <script>
            (function () {
                const boxes = Array.from(document.querySelectorAll('[data-otp-box]'));
                const hidden = document.getElementById('otp-value');
                const submit = document.getElementById('verify-submit');
                const form = document.getElementById('verify-form');

                function sync() {
                    const value = boxes.map(b => b.value.replace(/\D/g, '')).join('');
                    hidden.value = value;
                    if (value.length === boxes.length) {
                        submit.removeAttribute('disabled');
                        tryAutoSubmit();
                    } else {
                        submit.setAttribute('disabled', 'disabled');
                    }
                }

                if (hidden.value) {
                    const digits = hidden.value.replace(/\D/g, '').slice(0, boxes.length).split('');
                    boxes.forEach((box, idx) => { box.value = digits[idx] ?? ''; });
                }
                sync();

                boxes.forEach((box, index) => {
                    box.addEventListener('input', (event) => {
                        const digit = event.target.value.replace(/\D/g, '').slice(0, 1);
                        event.target.value = digit;
                        if (digit && index < boxes.length - 1) {
                            boxes[index + 1].focus();
                            boxes[index + 1].select();
                        }
                        sync();
                    });

                    box.addEventListener('keydown', (event) => {
                        if (event.key === 'Backspace' && !event.target.value && index > 0) {
                            boxes[index - 1].focus();
                        }
                        if (event.key === 'ArrowLeft' && index > 0) boxes[index - 1].focus();
                        if (event.key === 'ArrowRight' && index < boxes.length - 1) boxes[index + 1].focus();
                    });

                    box.addEventListener('paste', (event) => {
                        const data = (event.clipboardData || window.clipboardData).getData('text') || '';
                        const digits = data.replace(/\D/g, '').slice(0, boxes.length).split('');
                        if (!digits.length) return;
                        event.preventDefault();
                        boxes.forEach((b, i) => { b.value = digits[i] ?? ''; });
                        const nextIndex = Math.min(digits.length, boxes.length - 1);
                        boxes[nextIndex].focus();
                        sync();
                    });
                });

                let isSubmitting = false;
                form.addEventListener('submit', function (e) {
                    if (isSubmitting || submit.hasAttribute('disabled')) return;
                    isSubmitting = true;
                    submit.setAttribute('disabled', 'disabled');
                    submit.classList.add('opacity-70', 'cursor-not-allowed');
                    submit.querySelector('[data-label]')?.classList.add('hidden');
                    submit.querySelector('[data-loading]')?.classList.remove('hidden');
                });

                // Auto-submit when complete
                function tryAutoSubmit() {
                    if (boxes.every(b => b.value) && !isSubmitting) {
                        setTimeout(() => form.submit(), 500);
                    }
                }

                // Expiry timer
                const expiryTimer = document.getElementById('expiry-timer');
                const expiryDisplay = document.getElementById('expiry-display');
                if (expiryTimer && expiryTimer.dataset.expiry) {
                    const expiryTime = new Date(expiryTimer.dataset.expiry).getTime();
                    function expiryTick() {
                        const now = Date.now();
                        const diff = expiryTime - now;
                        if (diff <= 0) {
                            expiryDisplay.textContent = 'Süre doldu!';
                            expiryTimer.classList.remove('from-emerald-50', 'to-emerald-100', 'text-emerald-900');
                            expiryTimer.classList.add('bg-gradient-to-r', 'from-rose-50', 'to-rose-100', 'text-rose-900', 'border', 'border-rose-200');
                            return;
                        }
                        const minutes = Math.floor(diff / 60000);
                        const seconds = Math.floor((diff % 60000) / 1000);
                        expiryDisplay.textContent = `${minutes}:${seconds.toString().padStart(2, '0')}`;
                        setTimeout(expiryTick, 1000);
                    }
                    expiryTick();
                }

                // Shake animation on error
                @if ($errors->has('code') || $errors->has('email'))
                    setTimeout(() => {
                        boxes.forEach(box => box.classList.add('animate-shake'));
                        setTimeout(() => boxes.forEach(box => box.classList.remove('animate-shake')), 500);
                    }, 500);
                @endif

                const cooldownSeconds = {{ $resendCooldown }};
                const resendButton = document.getElementById('resend-button');
                const resendStatus = document.getElementById('resend-status');
                const resendTimer = document.getElementById('resend-timer');
                let remaining = cooldownSeconds;

                function tick() {
                    remaining -= 1;
                    if (remaining <= 0) {
                        resendButton.removeAttribute('disabled');
                        resendStatus.innerHTML = 'Yeni bir kod isteyebilirsiniz.';
                        return;
                    }
                    resendTimer.textContent = remaining;
                    setTimeout(tick, 1000);
                }

                setTimeout(tick, 1000);
            })();
        </script>
    @endpush
</x-guest-layout>
