@extends('layouts.site')

@section('title', 'Ödeme')

@section('content')
    <section class="container-shell grid gap-6 lg:grid-cols-[0.95fr_1.05fr]">
        <div class="space-y-6">
            <div class="surface-card p-6">
                <p class="text-sm font-semibold uppercase tracking-[0.22em] text-cyan-700">Ödeme Özeti</p>
                <h1 class="mt-2 text-3xl font-semibold text-slate-900">Rezervasyonu tamamla</h1>
                <div class="mt-6 space-y-3 text-sm text-slate-600">
                    <div class="soft-card flex items-center justify-between px-4 py-4">
                        <span>PNR</span>
                        <span class="font-semibold text-slate-900">{{ $booking->pnr }}</span>
                    </div>
                    <div class="soft-card flex items-center justify-between px-4 py-4">
                        <span>Firma</span>
                        <span class="font-semibold text-slate-900">{{ $booking->trip->company->name }}</span>
                    </div>
                    <div class="soft-card flex items-center justify-between px-4 py-4">
                        <span>Koltuklar</span>
                        <span class="font-semibold text-slate-900">{{ $booking->seatLocks->pluck('busSeat.seat_number')->implode(', ') }}</span>
                    </div>
                    <div class="soft-card flex items-center justify-between px-4 py-4">
                        <span>Toplam</span>
                        <span class="text-2xl font-semibold text-slate-900">{{ number_format($booking->total_amount, 0, ',', '.') }} TL</span>
                    </div>
                </div>
            </div>

            <div class="surface-card p-6">
                <h2 class="text-xl font-semibold text-slate-900">Demo Kart Bilgisi</h2>
                <p class="mt-3 text-sm leading-6 text-slate-500">
                    Bu ekranda gerçek ödeme altyapısı yoktur. Geçerli formatta bir kart bilgisi girdiğinizde ödeme simülasyonu tamamlanır.
                </p>
                <div class="mt-4 rounded-3xl bg-slate-900 p-5 text-white">
                    <p class="text-sm text-slate-300">Örnek Kart</p>
                    <p class="mt-2 text-2xl font-semibold tracking-[0.2em]">4111 1111 1111 1111</p>
                    <p class="mt-2 text-sm text-slate-300">SKT: 12/29 • CVV: 123</p>
                </div>
            </div>
        </div>

        <div class="surface-card p-6 sm:p-8">
            <form method="POST" action="{{ route('bookings.payment.process', $booking) }}" class="space-y-5">
                @csrf
                <div>
                    <label class="field-label">Kart Sahibi Adı</label>
                    <input type="text" name="card_holder_name" class="field-input" value="{{ old('card_holder_name', $booking->user?->name) }}" required>
                </div>

                <div>
                    <label class="field-label">Kart Numarası</label>
                    <input type="text" name="card_number" class="field-input" value="{{ old('card_number') }}" placeholder="0000 0000 0000 0000" required>
                </div>

                <div class="grid gap-5 sm:grid-cols-3">
                    <div>
                        <label class="field-label">SKT Ay</label>
                        <input type="text" name="expiry_month" class="field-input" value="{{ old('expiry_month') }}" placeholder="12" required>
                    </div>
                    <div>
                        <label class="field-label">SKT Yıl</label>
                        <input type="text" name="expiry_year" class="field-input" value="{{ old('expiry_year') }}" placeholder="29" required>
                    </div>
                    <div>
                        <label class="field-label">CVV</label>
                        <input type="password" name="cvv" class="field-input" value="{{ old('cvv') }}" placeholder="123" required>
                    </div>
                </div>

                <button type="submit" class="btn-primary w-full">Ödeme Yap</button>
            </form>
        </div>
    </section>
@endsection
