@extends('layouts.site')

@section('title', 'PNR Sorgula')

@section('content')
    <section class="container-shell grid gap-6 lg:grid-cols-[0.8fr_1.2fr]">
        <div class="surface-card p-6 sm:p-8">
            <p class="text-sm font-semibold uppercase tracking-[0.22em] text-cyan-700">PNR Sorgulama</p>
            <h1 class="mt-2 text-3xl font-semibold text-slate-900">Biletinizi PNR ile bulun</h1>
            <p class="mt-3 text-sm leading-6 text-slate-500">Giriş yapmadan da PNR kodunuz ve telefon ya da e-posta bilginiz ile rezervasyon detayınızı görüntüleyebilirsiniz.</p>

            <form method="POST" action="{{ route('pnr.lookup') }}" class="mt-8 space-y-5">
                @csrf
                <div>
                    <label class="field-label">PNR Kodu</label>
                    <input type="text" name="pnr" class="field-input" value="{{ old('pnr') }}" placeholder="Örn. AB12CD" required>
                </div>
                <div>
                    <label class="field-label">Telefon veya E-posta</label>
                    <input type="text" name="contact" class="field-input" value="{{ old('contact') }}" placeholder="Telefon veya e-posta" required>
                </div>
                <button type="submit" class="btn-primary w-full">Bileti Sorgula</button>
            </form>
        </div>

        <div class="surface-card p-6 sm:p-8">
            @isset($lookupBooking)
                <div>
                    <span class="badge-chip !border-emerald-100 !bg-emerald-50 !text-emerald-700">Kayıt Bulundu</span>
                    <h2 class="mt-4 text-2xl font-semibold text-slate-900">{{ $lookupBooking->trip->route_label }}</h2>
                    <p class="mt-2 text-sm text-slate-500">{{ $lookupBooking->trip->company->name }} • {{ $lookupBooking->trip->departure_at->format('d.m.Y H:i') }}</p>
                    <div class="mt-6 space-y-3">
                        <div class="soft-card flex items-center justify-between px-4 py-4"><span>PNR</span><span class="font-semibold text-slate-900">{{ $lookupBooking->pnr }}</span></div>
                        <div class="soft-card flex items-center justify-between px-4 py-4"><span>Yolcu Sayısı</span><span class="font-semibold text-slate-900">{{ $lookupBooking->passengers->count() }}</span></div>
                        <div class="soft-card px-4 py-4">
                            <p class="font-semibold text-slate-900">Yolcular</p>
                            <div class="mt-3 space-y-2 text-sm text-slate-500">
                                @foreach ($lookupBooking->passengers as $passenger)
                                    <p>{{ $passenger->full_name }} • Koltuk {{ $passenger->seat_number }}</p>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="flex h-full flex-col items-center justify-center rounded-[2rem] border border-dashed border-slate-200 bg-slate-50 p-8 text-center">
                    <h2 class="text-2xl font-semibold text-slate-900">Sorgu Sonucu Burada Görünecek</h2>
                    <p class="mt-3 max-w-md text-sm leading-6 text-slate-500">PNR kodunuzu ve iletişim bilginizi girdikten sonra rezervasyon bilgisi bu alanda listelenir.</p>
                    @if (!empty($lookupFailed))
                        <p class="mt-4 text-sm font-semibold text-rose-600">Girilen bilgiyle eşleşen bir rezervasyon bulunamadı.</p>
                    @endif
                </div>
            @endisset
        </div>
    </section>
@endsection
