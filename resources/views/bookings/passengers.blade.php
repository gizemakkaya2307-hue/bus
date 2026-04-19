@extends('layouts.site')

@section('title', 'Yolcu Bilgileri')

@section('content')
    <section class="container-shell grid gap-6 lg:grid-cols-[1.05fr_0.95fr]">
        <div class="surface-card p-6 sm:p-8">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.22em] text-cyan-700">Yolcu Bilgileri</p>
                    <h1 class="mt-2 text-3xl font-semibold text-slate-900">Her koltuk için yolcu bilgisini doldurun</h1>
                    <p class="mt-2 text-sm text-slate-500">Rezervasyonunuz {{ optional($booking->hold_expires_at)->format('H:i') }} tarihine kadar bekletiliyor.</p>
                </div>
                <span class="badge-chip">{{ $booking->seatLocks->count() }} Koltuk</span>
            </div>

            <form method="POST" action="{{ route('bookings.passengers.update', $booking) }}" class="mt-8 space-y-8">
                @csrf
                @method('PUT')

                @foreach ($booking->seatLocks as $index => $lock)
                    @php
                        $existingPassenger = $booking->passengers->firstWhere('bus_seat_id', $lock->bus_seat_id);
                    @endphp
                    <div class="soft-card p-5">
                        <div class="flex items-center justify-between">
                            <h2 class="text-lg font-semibold text-slate-900">Koltuk {{ $lock->busSeat->seat_number }}</h2>
                            <span class="badge-chip">{{ $lock->passenger_gender?->label() ?? 'Cinsiyet Seçilmedi' }}</span>
                        </div>

                        <div class="mt-5 grid gap-5 md:grid-cols-2">
                            <input type="hidden" name="passengers[{{ $index }}][bus_seat_id]" value="{{ $lock->bus_seat_id }}">

                            <div>
                                <label class="field-label">Ad</label>
                                <input type="text" name="passengers[{{ $index }}][first_name]" class="field-input" value="{{ old('passengers.'.$index.'.first_name', $existingPassenger?->first_name) }}" required>
                            </div>

                            <div>
                                <label class="field-label">Soyad</label>
                                <input type="text" name="passengers[{{ $index }}][last_name]" class="field-input" value="{{ old('passengers.'.$index.'.last_name', $existingPassenger?->last_name) }}" required>
                            </div>

                            <div>
                                <label class="field-label">T.C. Kimlik No</label>
                                <input type="text" name="passengers[{{ $index }}][identity_number]" class="field-input" value="{{ old('passengers.'.$index.'.identity_number', $existingPassenger?->identity_number) }}" maxlength="11" required>
                            </div>

                            <div>
                                <label class="field-label">Telefon</label>
                                <input type="text" name="passengers[{{ $index }}][phone]" class="field-input" value="{{ old('passengers.'.$index.'.phone', $existingPassenger?->phone) }}" required>
                            </div>

                            <div>
                                <label class="field-label">E-posta</label>
                                <input type="email" name="passengers[{{ $index }}][email]" class="field-input" value="{{ old('passengers.'.$index.'.email', $existingPassenger?->email) }}">
                            </div>

                            <div>
                                <label class="field-label">Cinsiyet</label>
                                <select name="passengers[{{ $index }}][gender]" class="field-select" required>
                                    <option value="female" @selected(old('passengers.'.$index.'.gender', $existingPassenger?->gender?->value ?? $lock->passenger_gender?->value) === 'female')>Kadın</option>
                                    <option value="male" @selected(old('passengers.'.$index.'.gender', $existingPassenger?->gender?->value ?? $lock->passenger_gender?->value) === 'male')>Erkek</option>
                                </select>
                            </div>
                        </div>
                    </div>
                @endforeach

                <button type="submit" class="btn-primary w-full">Ödeme Adımına Geç</button>
            </form>
        </div>

        <div class="space-y-6">
            <div class="surface-card p-6">
                <h2 class="text-xl font-semibold text-slate-900">Rezervasyon Özeti</h2>
                <div class="mt-5 space-y-3 text-sm text-slate-600">
                    <div class="soft-card flex items-center justify-between px-4 py-4">
                        <span>Firma</span>
                        <span class="font-semibold text-slate-900">{{ $booking->trip->company->name }}</span>
                    </div>
                    <div class="soft-card flex items-center justify-between px-4 py-4">
                        <span>Rota</span>
                        <span class="font-semibold text-slate-900">{{ $booking->trip->route_label }}</span>
                    </div>
                    <div class="soft-card flex items-center justify-between px-4 py-4">
                        <span>Tarih / Saat</span>
                        <span class="font-semibold text-slate-900">{{ $booking->trip->departure_at->format('d.m.Y H:i') }}</span>
                    </div>
                    <div class="soft-card flex items-center justify-between px-4 py-4">
                        <span>Toplam Tutar</span>
                        <span class="font-semibold text-slate-900">{{ number_format($booking->total_amount, 0, ',', '.') }} TL</span>
                    </div>
                </div>
            </div>

            <div class="surface-card p-6">
                <h2 class="text-xl font-semibold text-slate-900">Önemli Not</h2>
                <p class="mt-3 text-sm leading-6 text-slate-500">
                    Yolcu bilgileri kaydedilirken koltuk cinsiyet kuralı backend tarafında tekrar doğrulanır.
                    Kurala aykırı bir güncellemede işlem tamamlanmaz ve Türkçe hata mesajı gösterilir.
                </p>
            </div>
        </div>
    </section>
@endsection
