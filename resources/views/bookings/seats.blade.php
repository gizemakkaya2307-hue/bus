@extends('layouts.site')

@section('title', 'Koltuk Seçimi')

@section('content')
    <section
        class="container-shell grid gap-6 lg:grid-cols-[1.15fr_0.85fr]"
        x-data="{
            currentGender: 'female',
            selectedSeats: [],
            seatError: '',
            toggleSeat(seat) {
                const existing = this.selectedSeats.findIndex(item => item.seat_id === seat.id);
                if (existing >= 0) {
                    this.selectedSeats.splice(existing, 1);
                    this.seatError = '';
                    return;
                }

                if (this.selectedSeats.length >= 4) {
                    this.seatError = 'Bir rezervasyonda en fazla 4 koltuk seçebilirsiniz.';
                    return;
                }

                const adjacentSelection = this.selectedSeats.find(item => item.seat_id === seat.adjacent_seat_id);
                if (!adjacentSelection && seat.forbidden_genders.includes(this.currentGender)) {
                    this.seatError = 'Kadın-erkek yan yana oturma kuralı nedeniyle bu koltuk seçilemez.';
                    return;
                }

                this.selectedSeats.push({
                    seat_id: seat.id,
                    seat_number: seat.seat_number,
                    gender: this.currentGender,
                });
                this.seatError = '';
            },
            isSelected(seatId) {
                return this.selectedSeats.some(item => item.seat_id === seatId);
            },
            removeSeat(seatId) {
                this.selectedSeats = this.selectedSeats.filter(item => item.seat_id !== seatId);
            }
        }"
    >
        <div class="surface-card p-6 sm:p-8">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="text-sm font-semibold uppercase tracking-[0.22em] text-cyan-700">Koltuk Seçimi</p>
                    <h1 class="mt-2 text-3xl font-semibold text-slate-900">{{ $trip->company->name }} • {{ $trip->route_label }}</h1>
                    <p class="mt-2 text-sm text-slate-500">{{ $trip->departure_at->translatedFormat('d F Y, H:i') }} • {{ $trip->bus->layout_type->value }} düzen</p>
                </div>

                <div class="rounded-[1.75rem] bg-slate-900 px-5 py-4 text-white">
                    <p class="text-sm text-slate-300">Kalan Koltuk</p>
                    <p class="mt-2 text-3xl font-semibold">{{ $trip->remaining_seats }}</p>
                </div>
            </div>

            <div class="mt-8 flex flex-wrap gap-3">
                <span class="badge-chip">Boş Koltuk</span>
                <span class="badge-chip !border-rose-100 !bg-rose-50 !text-rose-700">Kadın Yolcu</span>
                <span class="badge-chip !border-sky-100 !bg-sky-50 !text-sky-700">Erkek Yolcu</span>
                <span class="badge-chip !border-amber-100 !bg-amber-50 !text-amber-700">Beklemede</span>
                <span class="badge-chip !border-cyan-100 !bg-cyan-50 !text-cyan-700">Seçili</span>
            </div>

            <div class="mt-8 overflow-x-auto">
                <div class="mx-auto min-w-[420px] max-w-2xl rounded-[2rem] border border-slate-200 bg-slate-50 px-6 py-8">
                    <div class="mx-auto mb-8 flex h-16 w-28 items-center justify-center rounded-3xl bg-slate-900 text-sm font-semibold text-white">Şoför</div>

                    <div class="space-y-4">
                        @foreach ($seatMap as $row)
                            <div class="flex items-center justify-center gap-4">
                                <div class="flex gap-3">
                                    @foreach (array_slice($row, 0, 2) as $seat)
                                        <button
                                            type="button"
                                            @click="toggleSeat(@js($seat))"
                                            class="seat-tile"
                                            :class="isSelected({{ $seat['id'] }}) ? 'seat-selected' : '{{ $seat['status'] === 'sold' ? ($seat['occupant_gender'] === 'female' ? 'seat-female' : 'seat-male') : ($seat['status'] === 'held' ? 'seat-held' : 'seat-available') }}'"
                                            {{ in_array($seat['status'], ['held', 'sold'], true) ? 'disabled' : '' }}
                                        >
                                            {{ $seat['seat_number'] }}
                                        </button>
                                    @endforeach
                                </div>
                                <div class="h-px w-10 bg-slate-200"></div>
                                <div class="flex gap-3">
                                    @foreach (array_slice($row, 2) as $seat)
                                        <button
                                            type="button"
                                            @click="toggleSeat(@js($seat))"
                                            class="seat-tile"
                                            :class="isSelected({{ $seat['id'] }}) ? 'seat-selected' : '{{ $seat['status'] === 'sold' ? ($seat['occupant_gender'] === 'female' ? 'seat-female' : 'seat-male') : ($seat['status'] === 'held' ? 'seat-held' : 'seat-available') }}'"
                                            {{ in_array($seat['status'], ['held', 'sold'], true) ? 'disabled' : '' }}
                                        >
                                            {{ $seat['seat_number'] }}
                                        </button>
                                    @endforeach
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>

        <div class="space-y-6">
            <div class="surface-card p-6">
                <h2 class="text-xl font-semibold text-slate-900">Ön Cinsiyet Seçimi</h2>
                <p class="mt-2 text-sm text-slate-500">Yeni koltuğu eklemeden önce yolcunun cinsiyetini seçin.</p>

                <div class="mt-5 grid grid-cols-2 gap-3">
                    <button type="button" @click="currentGender = 'female'" class="rounded-2xl border px-4 py-3 text-sm font-semibold transition" :class="currentGender === 'female' ? 'border-rose-300 bg-rose-50 text-rose-700' : 'border-slate-200 bg-white text-slate-600'">Kadın</button>
                    <button type="button" @click="currentGender = 'male'" class="rounded-2xl border px-4 py-3 text-sm font-semibold transition" :class="currentGender === 'male' ? 'border-sky-300 bg-sky-50 text-sky-700' : 'border-slate-200 bg-white text-slate-600'">Erkek</button>
                </div>

                <p class="mt-4 text-sm font-medium text-rose-600" x-text="seatError" x-show="seatError"></p>
            </div>

            <div class="surface-card p-6">
                <div class="flex items-center justify-between">
                    <h2 class="text-xl font-semibold text-slate-900">Seçilen Koltuklar</h2>
                    <span class="badge-chip" x-text="selectedSeats.length + ' / 4'"></span>
                </div>

                <div class="mt-5 space-y-3">
                    <template x-for="seat in selectedSeats" :key="seat.seat_id">
                        <div class="soft-card flex items-center justify-between px-4 py-4">
                            <div>
                                <p class="font-semibold text-slate-900" x-text="'Koltuk ' + seat.seat_number"></p>
                                <p class="mt-1 text-sm text-slate-500" x-text="seat.gender === 'female' ? 'Kadın yolcu' : 'Erkek yolcu'"></p>
                            </div>
                            <button type="button" class="text-sm font-semibold text-rose-600" @click="removeSeat(seat.seat_id)">Kaldır</button>
                        </div>
                    </template>

                    <div x-show="selectedSeats.length === 0" class="soft-card p-5 text-sm text-slate-500">
                        Henüz seçim yapılmadı.
                    </div>
                </div>

                <form method="POST" action="{{ route('bookings.seats.store', $trip) }}" class="mt-6">
                    @csrf
                    <template x-for="(seat, index) in selectedSeats" :key="seat.seat_id + '-input'">
                        <div>
                            <input type="hidden" :name="'seats[' + index + '][seat_id]'" :value="seat.seat_id">
                            <input type="hidden" :name="'seats[' + index + '][gender]'" :value="seat.gender">
                        </div>
                    </template>
                    <button type="submit" class="btn-primary w-full" :disabled="selectedSeats.length === 0">Devam Et</button>
                </form>
            </div>

            <div class="surface-card p-6">
                <h2 class="text-xl font-semibold text-slate-900">Kural Bilgilendirmesi</h2>
                <p class="mt-3 text-sm leading-6 text-slate-500">
                    Eğer bir kadın yolcunun yanında erkek yolcu ya da erkek yolcunun yanında kadın yolcu bulunuyorsa, tekil seçim engellenir.
                    Aynı rezervasyon içinde birlikte alınan komşu koltuklarda kadın + erkek kombinasyonuna izin verilir.
                </p>
            </div>
        </div>
    </section>
@endsection
