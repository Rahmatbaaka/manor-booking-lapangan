@extends('layouts.public_layout')

@php
    $venue_name = $venue_setting->venue_name ?? 'Manor Booking Lapangan';
    $venue_description = $venue_setting->description ?? 'Sistem informasi dan reservasi lapangan olahraga resmi yang dikelola oleh Manajemen Olahraga — Fakultas Ilmu Keolahragaan dan Kesehatan (FIKK), Universitas Negeri Surabaya.';
    $venue_address = $venue_setting->address ?? 'Kampus UNESA Lidah Wetan, Jl. Lidah Wetan, Kec. Lakarsantri, Surabaya, Jawa Timur 60213';
    $venue_maps_url = $venue_setting->google_maps_url ?? 'https://maps.google.com/?q=FIKK+UNESA+Lidah+Wetan+Surabaya';
    $venue_whatsapp = $venue_setting->contact_whatsapp ?? null;
    $open_time = isset($venue_setting->open_time) ? substr($venue_setting->open_time, 0, 5) : '08:00';
    $close_time = isset($venue_setting->close_time) ? substr($venue_setting->close_time, 0, 5) : '22:00';
    $formatted_date = \Carbon\Carbon::parse($selected_date)->translatedFormat('l, d F Y');
@endphp

@section('title', $venue_name.' — Reservasi Lapangan Olahraga FIKK UNESA')

@section('content')
    {{-- 1. HERO SECTION (Asymmetric Split Grid) --}}
    <section id="beranda" class="border-b-[3px] border-black dark:border-zinc-700 bg-brutal_cream dark:bg-brutal_dark">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                {{-- Kolom Kiri: Kartu Kuning Dominan --}}
                <div class="lg:col-span-7 bg-brutal_yellow text-black border-2 border-black shadow-brutal p-6 sm:p-8 lg:p-10 flex flex-col justify-between gap-6">
                    <div class="space-y-4">
                        <div class="inline-flex flex-wrap items-center gap-2">
                            <span class="bg-black text-brutal_yellow px-3 py-1 text-xs font-black uppercase tracking-widest">
                                {{ $venue_name }}
                            </span>
                            <span class="bg-white text-black border-2 border-black px-2.5 py-0.5 font-mono text-xs font-extrabold">
                                SEN–JUM 15:00–22:00 | SAB–MIN 07:00–22:00 WIB
                            </span>
                        </div>

                        <h1 class="font-display text-3xl sm:text-4xl lg:text-5xl font-black uppercase tracking-tight leading-[1.08]">
                            BOOKING LAPANGAN OLAHRAGA CEPAT &amp; TRANSPARAN
                        </h1>

                        <p class="text-sm sm:text-base font-bold text-black/85 leading-relaxed max-w-2xl">
                            {{ $venue_description }}
                        </p>
                    </div>

                    <div class="space-y-5">
                        <div class="border-t-2 border-black pt-4 flex items-start gap-2.5 text-xs sm:text-sm font-bold">
                            <span class="bg-black text-white px-2 py-0.5 text-[10px] font-black uppercase shrink-0 mt-0.5">
                                LOKASI
                            </span>
                            <span>{{ $venue_address }}</span>
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <a href="#cek-jadwal" class="btn-brutal-dark text-xs sm:text-sm">
                                Cek Jadwal &amp; Sewa Sekarang
                            </a>
                            <a href="#daftar-lapangan" class="inline-flex items-center justify-center gap-2 bg-white hover:bg-brutal_tint text-black font-extrabold uppercase tracking-wide border-2 border-black shadow-brutal_sm active:translate-x-[2px] active:translate-y-[2px] active:shadow-none px-4 py-2.5 text-xs sm:text-sm transition-all">
                                Lihat Unit Lapangan
                            </a>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Ringkasan Venue + Co-Branding FIKK UNESA --}}
                <div class="lg:col-span-5 flex flex-col gap-6">
                    <div class="card-brutal p-6 flex-1 flex flex-col justify-between gap-5">
                        <div class="space-y-4">
                            <div class="flex items-center justify-between gap-2 border-b-2 border-black dark:border-zinc-700 pb-3">
                                <span class="badge-brutal bg-manor_teal text-white">
                                    STATUS ARENA HARI INI
                                </span>
                                <span class="font-mono text-xs font-extrabold uppercase text-emerald-700 dark:text-emerald-400">
                                    OPERASIONAL
                                </span>
                            </div>

                            <div class="grid grid-cols-2 gap-4">
                                <div class="border-2 border-black dark:border-zinc-700 bg-brutal_tint dark:bg-brutal_dark p-4">
                                    <div class="text-[11px] font-black uppercase tracking-wider text-zinc-700 dark:text-zinc-300">
                                        Unit Siap Pakai
                                    </div>
                                    <div class="mt-1 font-display text-3xl font-black text-black dark:text-brutal_yellow">
                                        {{ $available_courts_count }}
                                    </div>
                                    <div class="text-xs font-bold text-zinc-700 dark:text-zinc-300">
                                        dari {{ $sport_categories->count() }} kategori aktif
                                    </div>
                                </div>

                                <div class="border-2 border-black dark:border-zinc-700 bg-brutal_cream dark:bg-brutal_dark p-4">
                                    <div class="text-[11px] font-black uppercase tracking-wider text-zinc-700 dark:text-zinc-300">
                                        Tarif Sewa per Jam
                                    </div>
                                    <div class="mt-1 font-mono text-sm sm:text-base font-black text-black dark:text-white">
                                        Siang (07–18): Rp 75.000
                                    </div>
                                    <div class="font-mono text-sm sm:text-base font-black text-black dark:text-brutal_yellow">
                                        Malam (18–22): Rp 100.000
                                    </div>
                                </div>
                            </div>
                        </div>

                        {{-- Emblem Co-Branding FIKK UNESA --}}
                        <div class="border-2 border-black dark:border-zinc-700 bg-brutal_cream dark:bg-brutal_dark p-4 flex items-center gap-4 shadow-brutal_sm dark:shadow-[2px_2px_0px_0px_#000000]">
                            <div class="flex items-center gap-2 shrink-0">
                                <div class="bg-black border-2 border-black dark:border-zinc-700 p-1">
                                    <img src="{{ asset('images/logos/logo_fikk.webp') }}" alt="Logo FIKK UNESA" class="h-10 w-10 object-contain">
                                </div>
                                <div class="bg-black border-2 border-black dark:border-zinc-700 p-1">
                                    <img src="{{ asset('images/logos/logo_unesa.webp') }}" alt="Logo UNESA" class="h-10 w-10 object-contain">
                                </div>
                            </div>
                            <div class="min-w-0">
                                <div class="text-[10px] font-black uppercase tracking-widest text-manor_teal">
                                    PENGELOLA RESMI
                                </div>
                                <div class="text-xs sm:text-sm font-black uppercase leading-snug text-black dark:text-white">
                                    Dikelola oleh Manajemen Olahraga &bull; FIKK UNESA
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- 2. KATALOG UNIT LAPANGAN (CMS Driven) --}}
    <section id="daftar-lapangan" class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5">
            <div class="space-y-2">
                <span class="badge-brutal bg-brutal_yellow text-black">
                    KATALOG ARENA
                </span>
                <h2 class="font-display text-2xl sm:text-3xl font-black uppercase tracking-tight">
                    Daftar Unit Lapangan &amp; Tarif Sewa
                </h2>
                <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300 max-w-2xl">
                    Pilih unit lapangan yang sesuai dengan kebutuhan latihan atau pertandingan Anda. Tarif transparan per jam tanpa biaya tersembunyi.
                </p>
            </div>

            {{-- Filter Kategori --}}
            @if ($sport_categories->isNotEmpty())
                <div class="flex flex-wrap items-center gap-2">
                    <a
                        href="{{ route('home', ['date' => $selected_date]) }}#daftar-lapangan"
                        class="px-3.5 py-2 text-xs font-extrabold uppercase tracking-wider border-2 border-black dark:border-zinc-700 transition-all {{ !$selected_category_slug ? 'bg-brutal_yellow text-black shadow-brutal_sm' : 'bg-white dark:bg-brutal_card_dark hover:bg-brutal_tint dark:hover:bg-zinc-800' }}"
                    >
                        Semua ({{ $all_active_courts->count() }})
                    </a>
                    @foreach ($sport_categories as $category)
                        <a
                            href="{{ route('home', ['category' => $category->slug, 'date' => $selected_date]) }}#daftar-lapangan"
                            class="px-3.5 py-2 text-xs font-extrabold uppercase tracking-wider border-2 border-black dark:border-zinc-700 transition-all {{ $selected_category_slug === $category->slug ? 'bg-brutal_yellow text-black shadow-brutal_sm' : 'bg-white dark:bg-brutal_card_dark hover:bg-brutal_tint dark:hover:bg-zinc-800' }}"
                        >
                            {{ $category->name }}
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        @if ($courts->isEmpty())
            <div class="card-brutal p-10 text-center space-y-2">
                <div class="font-display text-lg font-black uppercase">
                    Belum Ada Unit Lapangan Tersedia
                </div>
                <p class="text-sm font-medium text-zinc-600 dark:text-zinc-400">
                    Unit lapangan untuk kategori ini belum ditambahkan oleh pengelola.
                </p>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach ($courts as $court)
                    <article class="card-brutal flex flex-col overflow-hidden">
                        {{-- Foto Lapangan --}}
                        <div class="relative h-52 border-b-2 border-black dark:border-zinc-700 bg-brutal_tint dark:bg-zinc-900 overflow-hidden">
                            @if ($court->image_path)
                                <img
                                    src="{{ Storage::url($court->image_path) }}"
                                    alt="{{ $court->court_name }}"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <div class="h-full w-full flex flex-col items-center justify-center p-6 text-center bg-gradient-to-br from-brutal_tint to-brutal_yellow/40 dark:from-zinc-900 dark:to-zinc-800">
                                    <span class="font-display text-xl font-black uppercase text-black dark:text-brutal_yellow">
                                        {{ $court->court_name }}
                                    </span>
                                    <span class="mt-1 text-xs font-extrabold uppercase tracking-wider text-zinc-600 dark:text-zinc-400">
                                        {{ $court->sport_category?->name ?? 'Olahraga' }} &bull; Manor FIKK UNESA
                                    </span>
                                </div>
                            @endif

                            <div class="absolute top-3 left-3">
                                <span class="badge-brutal bg-manor_teal text-white">
                                    {{ strtoupper($court->sport_category?->name ?? 'UMUM') }}
                                </span>
                            </div>

                            <div class="absolute top-3 right-3">
                                @if ($court->status === 'available')
                                    <span class="badge-brutal bg-emerald-300 text-black">
                                        TERSEDIA
                                    </span>
                                @else
                                    <span class="badge-brutal bg-manor_orange text-black">
                                        MAINTENANCE
                                    </span>
                                @endif
                            </div>
                        </div>

                        {{-- Detail Unit --}}
                        <div class="p-6 flex-1 flex flex-col justify-between gap-5">
                            <div class="space-y-3">
                                <h3 class="font-display text-xl font-black uppercase tracking-tight">
                                    {{ $court->court_name }}
                                </h3>

                                <div class="inline-block bg-brutal_yellow text-black border-2 border-black px-3 py-1 font-mono text-xs sm:text-sm font-black shadow-brutal_sm">
                                    Rp 75.000 (Siang) &bull; Rp 100.000 (Malam) / JAM
                                </div>

                                @if ($court->facilities)
                                    <p class="text-xs sm:text-sm font-medium text-zinc-700 dark:text-zinc-300 leading-relaxed">
                                        <span class="font-black uppercase text-black dark:text-white">Fasilitas:</span>
                                        {{ $court->facilities }}
                                    </p>
                                @endif
                            </div>

                            <div class="pt-2">
                                @if ($court->status === 'maintenance')
                                    <button type="button" disabled class="w-full py-2.5 px-4 text-xs font-extrabold uppercase tracking-wider border-2 border-black bg-zinc-300 text-zinc-700 cursor-not-allowed">
                                        Sedang Dalam Perawatan
                                    </button>
                                @elseif (Route::has('user.bookings.create'))
                                    <a
                                        href="{{ auth()->check() ? route('user.bookings.create', ['court_id' => $court->id, 'date' => $selected_date]) : route('login') }}"
                                        class="btn-brutal-yellow text-xs w-full"
                                    >
                                        Sewa Lapangan Ini
                                    </a>
                                @else
                                    <a
                                        href="{{ auth()->check() ? '#cek-jadwal' : route('login') }}"
                                        class="btn-brutal-yellow text-xs w-full"
                                    >
                                        {{ auth()->check() ? 'Cek Slot Jadwal' : 'Login Untuk Sewa' }}
                                    </a>
                                @endif
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>
        @endif
    </section>

    {{-- 3. MATRIKS CEK JADWAL HARIAN (Publik Tanpa Login) --}}
    <section id="cek-jadwal" class="border-t-[3px] border-b-[3px] border-black dark:border-zinc-700 bg-white dark:bg-brutal_card_dark">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12 sm:py-16 space-y-8">
            <div class="flex flex-col lg:flex-row lg:items-end justify-between gap-6">
                <div class="space-y-2">
                    <span class="badge-brutal bg-black text-brutal_yellow dark:bg-brutal_yellow dark:text-black">
                        REALTIME AVAILABILITY
                    </span>
                    <h2 class="font-display text-2xl sm:text-3xl font-black uppercase tracking-tight">
                        Matriks Cek Jadwal Harian
                    </h2>
                    <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300">
                        Menampilkan ketersediaan slot per jam untuk tanggal:
                        <span class="font-mono font-black text-black dark:text-brutal_yellow underline">
                            {{ $formatted_date }}
                        </span>
                    </p>
                </div>

                {{-- Filter Tanggal --}}
                <form
                    method="GET"
                    action="{{ route('home') }}#cek-jadwal"
                    class="flex flex-wrap items-end gap-3"
                >
                    @if ($selected_category_slug)
                        <input type="hidden" name="category" value="{{ $selected_category_slug }}">
                    @endif

                    <div>
                        <label for="schedule_date" class="block text-[11px] font-black uppercase tracking-wider mb-1">
                            Pilih Tanggal Main
                        </label>
                        <input
                            id="schedule_date"
                            type="date"
                            name="date"
                            value="{{ $selected_date }}"
                            class="input-brutal font-mono text-sm py-2 w-auto"
                        >
                    </div>

                    <button type="submit" class="btn-brutal-yellow text-xs py-2.5 px-4">
                        Tampilkan Jadwal
                    </button>

                    <a
                        href="{{ route('home', array_filter(['date' => now()->toDateString(), 'category' => $selected_category_slug])) }}#cek-jadwal"
                        class="btn-brutal-outline text-xs py-2.5 px-3"
                    >
                        Hari Ini
                    </a>
                    <a
                        href="{{ route('home', array_filter(['date' => now()->addDay()->toDateString(), 'category' => $selected_category_slug])) }}#cek-jadwal"
                        class="btn-brutal-outline text-xs py-2.5 px-3"
                    >
                        Besok
                    </a>
                </form>
            </div>

            {{-- Legend Kode Warna --}}
            <div class="flex flex-wrap items-center gap-3 p-4 border-2 border-black dark:border-zinc-700 bg-brutal_cream dark:bg-brutal_dark">
                <span class="text-xs font-black uppercase tracking-wider mr-1">Keterangan Slot:</span>
                <span class="badge-brutal bg-emerald-300 text-black">TERSEDIA</span>
                <span class="badge-brutal bg-amber-300 text-black">MENUNGGU PEMBAYARAN</span>
                <span class="badge-brutal bg-manor_orange text-black">PROSES BAYAR</span>
                <span class="badge-brutal bg-red-400 text-black">TERBOOKING</span>
                <span class="badge-brutal bg-purple-300 text-black">DIBLOKIR / KEGIATAN</span>
                <span class="badge-brutal bg-zinc-200 text-zinc-700">TUTUP (H-1 JAM)</span>
                <span class="badge-brutal bg-zinc-300 text-black">MAINTENANCE</span>
            </div>

            {{-- Grid Matriks Per Unit Lapangan --}}
            @if ($all_active_courts->isEmpty())
                <div class="card-brutal p-8 text-center font-bold text-zinc-600 dark:text-zinc-400">
                    Belum ada unit lapangan aktif untuk ditampilkan pada jadwal.
                </div>
            @else
                <div class="space-y-6">
                    @foreach ($all_active_courts as $court)
                        <div class="border-2 border-black dark:border-zinc-700 bg-brutal_cream dark:bg-brutal_dark shadow-brutal dark:shadow-[4px_4px_0px_0px_#000000] overflow-hidden">
                            <div class="px-5 py-4 border-b-2 border-black dark:border-zinc-700 bg-brutal_tint dark:bg-zinc-900 flex flex-wrap items-center justify-between gap-3">
                                <div class="flex flex-wrap items-center gap-2.5">
                                    <span class="badge-brutal bg-manor_teal text-white">
                                        {{ strtoupper($court->sport_category?->name ?? 'UMUM') }}
                                    </span>
                                    <h3 class="font-display text-lg font-black uppercase">
                                        {{ $court->court_name }}
                                    </h3>
                                </div>
                                <span class="font-mono text-xs sm:text-sm font-black bg-brutal_yellow text-black border-2 border-black px-2.5 py-1">
                                    75k (07–18) &bull; 100k (18–22)
                                </span>
                            </div>

                            <div class="p-5">
                                <div class="grid grid-cols-2 sm:grid-cols-4 md:grid-cols-7 gap-2.5">
                                    @foreach ($time_slots as $time_slot)
                                        @php
                                            $slot_status = $schedule_matrix[$court->id][$time_slot['start']] ?? 'available';
                                            $block_reason = $blocked_reasons[$court->id][$time_slot['start']] ?? null;

                                            $slot_classes = match ($slot_status) {
                                                'booked' => 'bg-red-400 text-black',
                                                'pending' => 'bg-manor_orange text-black',
                                                'waiting_payment' => 'bg-amber-300 text-black cursor-not-allowed',
                                                'blocked' => 'bg-purple-300 text-black',
                                                'closed' => 'bg-zinc-200 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400 opacity-85 cursor-not-allowed',
                                                'maintenance' => 'bg-zinc-300 text-zinc-800',
                                                default => 'bg-emerald-300 text-black hover:bg-emerald-400',
                                            };

                                            $slot_text = match ($slot_status) {
                                                'booked' => 'TERBOOKING',
                                                'pending' => 'PROSES BAYAR',
                                                'waiting_payment' => 'MENUNGGU PEMBAYARAN',
                                                'blocked' => 'DIBLOKIR / KEGIATAN',
                                                'closed' => 'TUTUP (H-1 JAM)',
                                                'maintenance' => 'MAINTENANCE',
                                                default => 'TERSEDIA',
                                            };
                                        @endphp

                                        @if ($slot_status === 'available' && Route::has('user.bookings.create'))
                                            <a
                                                href="{{ auth()->check() ? route('user.bookings.create', ['court_id' => $court->id, 'date' => $selected_date, 'start_time' => $time_slot['label']]) : route('login') }}"
                                                class="border-2 border-black p-2.5 text-center shadow-brutal_sm active:translate-x-[2px] active:translate-y-[2px] active:shadow-none transition-all {{ $slot_classes }}"
                                            >
                                                <div class="flex items-center justify-between gap-1 font-mono text-xs sm:text-sm font-black">
                                                    <span>{{ $time_slot['label'] }}</span>
                                                    <span class="bg-black text-brutal_yellow px-1.5 py-0.5 text-[10px]">{{ $time_slot['price_label'] }}</span>
                                                </div>
                                                <div class="mt-1 text-[10px] font-black uppercase tracking-wider">
                                                    {{ $slot_text }}
                                                </div>
                                            </a>
                                        @else
                                            <div
                                                @if ($block_reason) title="{{ $block_reason }}" @endif
                                                class="border-2 border-black p-2.5 text-center shadow-brutal_sm {{ $slot_classes }}"
                                            >
                                                <div class="flex items-center justify-between gap-1 font-mono text-xs sm:text-sm font-black">
                                                    <span>{{ $time_slot['label'] }}</span>
                                                    <span class="bg-black/80 text-white px-1.5 py-0.5 text-[10px]">{{ $time_slot['price_label'] }}</span>
                                                </div>
                                                <div class="mt-1 text-[10px] font-black uppercase tracking-wider">
                                                    {{ $slot_text }}
                                                </div>
                                            </div>
                                        @endif
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>

    {{-- 4. SOROTAN LOKASI VENUE & ARAH PETA --}}
    <section class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="card-brutal bg-brutal_tint dark:bg-brutal_card_dark p-6 sm:p-8 lg:p-10 grid grid-cols-1 lg:grid-cols-12 gap-8 items-center">
            <div class="lg:col-span-8 space-y-3">
                <span class="badge-brutal bg-manor_navy text-white">
                    PETA &amp; KONTAK VENUE
                </span>
                <h2 class="font-display text-2xl sm:text-3xl font-black uppercase tracking-tight">
                    Kunjungi {{ $venue_name }}
                </h2>
                <p class="text-sm sm:text-base font-bold text-zinc-800 dark:text-zinc-200 leading-relaxed">
                    {{ $venue_address }}
                </p>
                <div class="flex flex-wrap items-center gap-4 pt-1 font-mono text-xs sm:text-sm font-bold">
                    <span class="bg-white dark:bg-brutal_dark border-2 border-black dark:border-zinc-700 px-3 py-1.5">
                        Jam Buka: {{ $open_time }} – {{ $close_time }} WIB
                    </span>
                    @if ($venue_whatsapp)
                        <span class="bg-white dark:bg-brutal_dark border-2 border-black dark:border-zinc-700 px-3 py-1.5">
                            WA Admin: {{ $venue_whatsapp }}
                        </span>
                    @endif
                </div>
            </div>

            <div class="lg:col-span-4 flex flex-col sm:flex-row lg:flex-col gap-3">
                <a
                    href="{{ $venue_maps_url }}"
                    target="_blank"
                    rel="noopener noreferrer"
                    class="btn-brutal-yellow text-xs sm:text-sm w-full"
                >
                    Buka Lokasi di Google Maps &rarr;
                </a>
                @if ($venue_whatsapp)
                    <a
                        href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $venue_whatsapp) }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-brutal-outline text-xs sm:text-sm w-full"
                    >
                        Chat WhatsApp Pengelola
                    </a>
                @endif
            </div>
        </div>
    </section>
@endsection
