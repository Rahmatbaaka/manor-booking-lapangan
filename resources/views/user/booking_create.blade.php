@extends('layouts.user_layout')

@section('title', 'Booking Lapangan — Manor Booking Lapangan')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <span class="inline-block bg-black text-brutal_yellow px-2 py-0.5 text-[11px] font-black uppercase tracking-wider">
                RESERVASI BARU
            </span>
            <h1 class="mt-1 font-display text-2xl font-black uppercase tracking-tight">
                Booking Lapangan Olahraga
            </h1>
        </div>
        <a href="{{ route('user.bookings.index') }}" class="btn-brutal-dark text-xs">
            Riwayat Booking Saya
        </a>
    </div>
@endsection

@section('content')
    @php
        $open_time = isset($venue_setting->open_time) ? substr($venue_setting->open_time, 0, 5) : '08:00';
        $close_time = isset($venue_setting->close_time) ? substr($venue_setting->close_time, 0, 5) : '22:00';
        $court_rates = $courts->mapWithKeys(fn ($c) => [$c->id => [
            'name' => $c->court_name,
            'category' => $c->sport_category?->name ?? 'Umum',
            'rate' => (int) $c->hourly_rate,
        ]])->all();
    @endphp

    <div
        x-data="{
            court_rates: @js($court_rates),
            time_options: @js($start_time_options),
            weekday_hours: @js($weekday_hours),
            weekend_hours: @js($weekend_hours),
            day_rate: {{ $day_rate }},
            night_rate: {{ $night_rate }},
            night_start_hour: {{ $night_start_hour }},
            min_booking_iso: '{{ now()->addHour()->format('Y-m-d\TH:i') }}',
            court_id: '{{ old('court_id', $selected_court_id ?? ($courts->first()?->id ?? '')) }}',
            booking_date: '{{ old('booking_date', $selected_date) }}',
            start_time: '{{ old('start_time', $selected_start_time ?? ($start_time_options[0] ?? '15:00')) }}',
            duration_hours: {{ (int) old('duration_hours', 1) }},
            get operating_hours() {
                if (!this.booking_date) return this.weekday_hours;
                const day = new Date(this.booking_date + 'T00:00:00').getDay();
                return (day === 0 || day === 6) ? this.weekend_hours : this.weekday_hours;
            },
            is_outside_operating_hours(time_option) {
                if (!time_option) return false;
                const hour = parseInt(time_option.split(':')[0], 10);
                return hour < this.operating_hours.open_hour || hour >= this.operating_hours.close_hour;
            },
            is_slot_closed(time_option) {
                if (!this.booking_date || !time_option) return false;
                return (this.booking_date + 'T' + time_option) < this.min_booking_iso;
            },
            is_slot_unavailable(time_option) {
                return this.is_outside_operating_hours(time_option) || this.is_slot_closed(time_option);
            },
            sync_available_start_time() {
                if (this.is_slot_unavailable(this.start_time)) {
                    const first_open = this.time_options.find(t => !this.is_slot_unavailable(t));
                    this.start_time = first_open || '';
                }
            },
            init() {
                this.sync_available_start_time();
            },
            get selected_court() {
                return this.court_rates[this.court_id] || null;
            },
            get price_breakdown() {
                if (!this.start_time) {
                    return { day_hours: 0, night_hours: 0, day_subtotal: 0, night_subtotal: 0, total: 0 };
                }
                const start_hour = parseInt(this.start_time.split(':')[0], 10);
                const end_hour = start_hour + Number(this.duration_hours || 1);
                let day_hours = 0;
                let night_hours = 0;
                for (let h = start_hour; h < end_hour; h++) {
                    if (h >= this.night_start_hour) {
                        night_hours++;
                    } else {
                        day_hours++;
                    }
                }
                const day_subtotal = day_hours * this.day_rate;
                const night_subtotal = night_hours * this.night_rate;
                return {
                    day_hours,
                    night_hours,
                    day_subtotal,
                    night_subtotal,
                    total: day_subtotal + night_subtotal,
                };
            },
            get estimated_total() {
                return this.price_breakdown.total;
            },
            get end_time_label() {
                if (!this.start_time) return '-';
                const hour = parseInt(this.start_time.split(':')[0], 10);
                const end_hour = hour + Number(this.duration_hours || 1);
                return String(end_hour).padStart(2, '0') + ':00';
            },
            format_rupiah(amount) {
                return 'Rp ' + new Intl.NumberFormat('id-ID').format(amount);
            }
        }"
        class="grid grid-cols-1 lg:grid-cols-12 gap-8"
    >
        {{-- Form Reservasi --}}
        <div class="lg:col-span-7">
            <div class="card-brutal p-6 sm:p-8 space-y-6">
                @if ($courts->isEmpty())
                    <div class="border-2 border-black bg-brutal_yellow text-black p-5 font-bold text-sm">
                        Saat ini belum ada unit lapangan yang tersedia untuk dipesan. Silakan cek kembali nanti atau hubungi pengelola.
                    </div>
                @else
                    <form method="POST" action="{{ route('user.bookings.store') }}" class="space-y-5">
                        @csrf

                        <div>
                            <label for="court_id" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                                Pilih Unit Lapangan *
                            </label>
                            <select
                                id="court_id"
                                name="court_id"
                                x-model="court_id"
                                required
                                class="input-brutal"
                            >
                                <option value="">-- Pilih Unit Lapangan --</option>
                                @foreach ($courts as $court)
                                    <option value="{{ $court->id }}">
                                        [{{ strtoupper($court->sport_category?->name ?? 'UMUM') }}] {{ $court->court_name }} — Rp {{ number_format($court->hourly_rate, 0, ',', '.') }}/jam
                                    </option>
                                @endforeach
                            </select>
                            @error('court_id')
                                <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">
                            <div>
                                <label for="booking_date" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                                    Tanggal Main *
                                </label>
                                <input
                                    id="booking_date"
                                    type="date"
                                    name="booking_date"
                                    x-model="booking_date"
                                    @change="sync_available_start_time()"
                                    min="{{ now()->toDateString() }}"
                                    value="{{ old('booking_date', $selected_date) }}"
                                    required
                                    class="input-brutal font-mono"
                                >
                                @error('booking_date')
                                    <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="start_time" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                                    Jam Mulai *
                                </label>
                                <select
                                    id="start_time"
                                    name="start_time"
                                    x-model="start_time"
                                    required
                                    class="input-brutal font-mono"
                                >
                                    <option value="" disabled x-show="start_time === ''">-- Tidak ada slot tersedia --</option>
                                    @foreach ($start_time_options as $time_option)
                                        <option
                                            value="{{ $time_option }}"
                                            x-show="!is_outside_operating_hours('{{ $time_option }}')"
                                            :disabled="is_slot_unavailable('{{ $time_option }}')"
                                            x-text="is_slot_closed('{{ $time_option }}') ? '{{ $time_option }} WIB — TUTUP (H-1 JAM)' : '{{ $time_option }} WIB'"
                                        >{{ $time_option }} WIB</option>
                                    @endforeach
                                </select>
                                @error('start_time')
                                    <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="duration_hours" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                                    Durasi (Jam) *
                                </label>
                                <select
                                    id="duration_hours"
                                    name="duration_hours"
                                    x-model.number="duration_hours"
                                    required
                                    class="input-brutal font-mono"
                                >
                                    @for ($hours = 1; $hours <= 6; $hours++)
                                        <option value="{{ $hours }}">{{ $hours }} Jam</option>
                                    @endfor
                                </select>
                                @error('duration_hours')
                                    <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>

                        <div class="border-2 border-black dark:border-zinc-700 bg-brutal_tint dark:bg-brutal_dark p-4 text-xs font-bold space-y-1">
                            <div>Jam Operasional: <span class="font-mono">Senin–Jumat 15:00–22:00 WIB | Sabtu–Minggu 07:00–22:00 WIB</span></div>
                            <div>Tarif Sewa: <span class="font-mono">Siang (07:00–18:00) Rp 75.000/jam | Malam (18:00–22:00) Rp 100.000/jam</span></div>
                            <div>Batas waktu unggah bukti transfer: <span class="font-mono">30 menit</span> setelah pesanan dibuat (minimal H-1 jam sebelum main).</div>
                        </div>

                        <div class="pt-2 flex flex-wrap items-center gap-3">
                            <button type="submit" class="btn-brutal-yellow text-xs sm:text-sm">
                                Lanjut ke Pembayaran &rarr;
                            </button>
                            <a href="{{ route('home') }}#cek-jadwal" class="btn-brutal-outline text-xs sm:text-sm">
                                Cek Matriks Jadwal
                            </a>
                        </div>
                    </form>
                @endif
            </div>
        </div>

        {{-- Ringkasan Kalkulasi Biaya Otomatis --}}
        <div class="lg:col-span-5">
            <div class="card-brutal p-6 space-y-5 bg-brutal_yellow dark:bg-brutal_card_dark">
                <div class="border-b-2 border-black dark:border-zinc-700 pb-3">
                    <span class="bg-black text-brutal_yellow px-2 py-0.5 text-[10px] font-black uppercase tracking-widest">
                        RINGKASAN BIAYA
                    </span>
                    <h2 class="mt-2 font-display text-xl font-black uppercase">
                        Estimasi Reservasi
                    </h2>
                </div>

                <div class="space-y-3 text-sm">
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold">Unit Lapangan</span>
                        <span class="font-black uppercase text-right" x-text="selected_court ? selected_court.name : '-'"></span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold">Rentang Jam</span>
                        <span class="font-mono font-black" x-text="start_time + ' – ' + end_time_label + ' WIB'"></span>
                    </div>
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold">Durasi Sewa</span>
                        <span class="font-mono font-black" x-text="duration_hours + ' Jam'"></span>
                    </div>
                    <div class="flex items-center justify-between gap-2" x-show="price_breakdown.day_hours > 0">
                        <span class="font-bold">Jam Siang (<span x-text="price_breakdown.day_hours"></span> jam &times; Rp 75.000)</span>
                        <span class="font-mono font-bold" x-text="format_rupiah(price_breakdown.day_subtotal)"></span>
                    </div>
                    <div class="flex items-center justify-between gap-2" x-show="price_breakdown.night_hours > 0">
                        <span class="font-bold">Jam Malam (<span x-text="price_breakdown.night_hours"></span> jam &times; Rp 100.000)</span>
                        <span class="font-mono font-bold" x-text="format_rupiah(price_breakdown.night_subtotal)"></span>
                    </div>
                </div>

                <div class="border-t-2 border-black dark:border-zinc-700 pt-4 flex items-center justify-between gap-2">
                    <span class="text-xs font-black uppercase tracking-wider">Total Bayar</span>
                    <span class="font-mono text-2xl font-black" x-text="format_rupiah(estimated_total)"></span>
                </div>
            </div>
        </div>
    </div>
@endsection
