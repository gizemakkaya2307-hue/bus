<x-guest-layout>
    <div class="space-y-6">
        <div>
            <p class="text-sm font-semibold uppercase tracking-[0.22em] text-cyan-700">E-posta Doğrulama</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">E-posta adresinizi doğrulayın</h1>
            <p class="mt-3 text-sm leading-6 text-slate-500">
                Kaydınızı tamamlamak için e-posta adresinize gönderdiğimiz bağlantıya tıklayın. Ulaşmadıysa yeni bir doğrulama bağlantısı isteyebilirsiniz.
            </p>
        </div>

        @if (session('status') == 'verification-link-sent')
            <div class="rounded-2xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                Yeni doğrulama bağlantısı e-posta adresinize gönderildi.
            </div>
        @endif

        <div class="flex flex-col gap-3 sm:flex-row">
            <form method="POST" action="{{ route('verification.send') }}" class="w-full">
                @csrf
                <x-primary-button class="w-full justify-center">Yeni Bağlantı Gönder</x-primary-button>
            </form>

            <form method="POST" action="{{ route('logout') }}" class="w-full">
                @csrf
                <button type="submit" class="btn-secondary w-full justify-center">Çıkış Yap</button>
            </form>
        </div>
    </div>
</x-guest-layout>
