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
            min_booking_iso: '{{ now()->addHour()->format('Y-m-d\TH:i') }}',
            court_id: '{{ old('court_id', $selected_court_id ?? ($courts->first()?->id ?? '')) }}',
            booking_date: '{{ old('booking_date', $selected_date) }}',
            start_time: '{{ old('start_time', $selected_start_time ?? ($start_time_options[0] ?? '08:00')) }}',
            duration_hours: {{ (int) old('duration_hours', 1) }},
            is_slot_closed(time_option) {
                if (!this.booking_date || !time_option) return false;
                return (this.booking_date + 'T' + time_option) < this.min_booking_iso;
            },
            sync_available_start_time() {
                if (this.is_slot_closed(this.start_time)) {
                    const first_open = this.time_options.find(t => !this.is_slot_closed(t));
                    this.start_time = first_open || '';
                }
            },
            init() {
                this.sync_available_start_time();
            },
            get selected_court() {
                return this.court_rates[this.court_id] || null;
            },
            get estimated_total() {
                if (!this.selected_court) return 0;
                return this.selected_court.rate * Number(this.duration_hours || 1);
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
                                    <option value="" disabled x-show="start_time === ''">-- Semua slot hari ini sudah tutup (H-1 jam) --</option>
                                    @foreach ($start_time_options as $time_option)
                                        <option
                                            value="{{ $time_option }}"
                                            :disabled="is_slot_closed('{{ $time_option }}')"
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
                            <div>Jam Operasional Venue: <span class="font-mono">{{ $open_time }} – {{ $close_time }} WIB</span></div>
                            <div>Batas waktu unggah bukti transfer: <span class="font-mono">30 menit</span> setelah pesanan dibuat.</div>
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
                    <div class="flex items-center justify-between gap-2">
                        <span class="font-bold">Tarif per Jam</span>
                        <span class="font-mono font-bold" x-text="selected_court ? format_rupiah(selected_court.rate) : '-'"></span>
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
