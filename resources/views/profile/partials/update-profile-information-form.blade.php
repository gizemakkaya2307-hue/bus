<section>
    <header>
        <h2 class="text-xl font-semibold text-slate-900">Profil Bilgileri</h2>
        <p class="mt-2 text-sm text-slate-500">Hesap bilgilerinizi ve iletişim numaranızı güncelleyin.</p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-5">
        @csrf
        @method('patch')

        <div class="grid gap-5 sm:grid-cols-2">
            <div>
                <x-input-label for="first_name" value="Ad" />
                <x-text-input id="first_name" name="first_name" type="text" class="mt-1 block w-full" :value="old('first_name', $user->first_name)" required autofocus autocomplete="given-name" />
                <x-input-error class="mt-2" :messages="$errors->get('first_name')" />
            </div>

            <div>
                <x-input-label for="last_name" value="Soyad" />
                <x-text-input id="last_name" name="last_name" type="text" class="mt-1 block w-full" :value="old('last_name', $user->last_name)" required autocomplete="family-name" />
                <x-input-error class="mt-2" :messages="$errors->get('last_name')" />
            </div>
        </div>

        <div>
            <x-input-label for="email" value="E-posta" />
            <x-text-input id="email" name="email" type="email" class="mt-1 block w-full" :value="old('email', $user->email)" required autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('email')" />
        </div>

        <div>
            <x-input-label for="phone" value="Telefon" />
            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone', $user->phone)" required autocomplete="tel" />
            <x-input-error class="mt-2" :messages="$errors->get('phone')" />
        </div>

        @if (method_exists($user, 'isPendingVerification') && $user->isPendingVerification())
            <div class="rounded-2xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-700">
                Hesabınız doğrulama bekliyor. Yeni kod girmek için
                <a href="{{ route('verification.code.show', ['email' => $user->email]) }}" class="font-semibold underline">OTP doğrulama ekranına</a>
                gidin.
            </div>
        @endif

        <div class="flex items-center gap-4">
            <x-primary-button>Bilgileri Kaydet</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p x-data="{ show: true }" x-show="show" x-transition x-init="setTimeout(() => show = false, 2000)" class="text-sm text-slate-500">Bilgiler güncellendi.</p>
            @endif
        </div>
    </form>
</section>
