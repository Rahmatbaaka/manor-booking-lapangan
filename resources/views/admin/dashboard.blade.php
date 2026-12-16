@extends('layouts.admin_layout')

@section('title', 'Dashboard CMS — Manor Booking Lapangan')
@section('page_title', 'Dashboard Ringkasan')

@section('content')
    <div class="space-y-8">
        {{-- Kartu Statistik Utama --}}
        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5">
            <div class="card-brutal p-5 bg-brutal_yellow dark:bg-brutal_yellow text-black">
                <div class="text-xs font-black uppercase tracking-wider">
                    Menunggu Verifikasi
                </div>
                <div class="mt-2 font-display text-4xl font-black">
                    {{ $stats['waiting_verification_bookings'] }}
                </div>
                <div class="mt-2 text-xs font-bold">
                    Pesanan butuh tinjauan bukti transfer
                </div>
            </div>

            <div class="card-brutal p-5">
                <div class="text-xs font-black uppercase tracking-wider text-zinc-600 dark:text-zinc-400">
                    Unit Lapangan
                </div>
                <div class="mt-2 font-display text-4xl font-black">
                    {{ $stats['available_courts'] }}<span class="text-xl text-zinc-500">/{{ $stats['total_courts'] }}</span>
                </div>
                <div class="mt-2 text-xs font-bold text-manor_teal">
                    {{ $stats['active_categories'] }} kategori olahraga aktif
                </div>
            </div>

            <div class="card-brutal p-5">
                <div class="text-xs font-black uppercase tracking-wider text-zinc-600 dark:text-zinc-400">
                    Booking Disetujui
                </div>
                <div class="mt-2 font-display text-4xl font-black">
                    {{ $stats['approved_bookings'] }}
                </div>
                <div class="mt-2 text-xs font-bold text-emerald-700 dark:text-emerald-400">
                    {{ $stats['active_payment_methods'] }} metode pembayaran aktif
                </div>
            </div>

            <div class="card-brutal p-5">
                <div class="text-xs font-black uppercase tracking-wider text-zinc-600 dark:text-zinc-400">
                    Total Pendapatan (ACC)
                </div>
                <div class="mt-2 font-mono text-2xl font-black">
                    Rp {{ number_format($stats['total_revenue'], 0, ',', '.') }}
                </div>
                <div class="mt-2 text-xs font-bold text-zinc-600 dark:text-zinc-400">
                    Akumulasi transaksi approved
                </div>
            </div>
        </div>

        {{-- Ringkasan Venue & Aksi Cepat CMS --}}
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            <div class="lg:col-span-7 card-brutal p-6 space-y-4">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b-2 border-black dark:border-zinc-700 pb-3">
                    <div>
                        <span class="badge-brutal bg-manor_teal text-white">PROFIL VENUE AKTIF</span>
                        <h2 class="mt-2 font-display text-xl font-black uppercase">
                            {{ $venue_setting->venue_name ?? 'Belum Dikonfigurasi' }}
                        </h2>
                    </div>
                    <a href="{{ route('admin.venue_settings.edit') }}" class="btn-brutal-yellow text-xs py-2 px-4">
                        Edit Pengaturan Venue
                    </a>
                </div>

                @if ($venue_setting)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <div class="text-xs font-black uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                                Jam Operasional
                            </div>
                            <div class="mt-1 font-mono font-bold">
                                {{ substr($venue_setting->open_time, 0, 5) }} – {{ substr($venue_setting->close_time, 0, 5) }} WIB
                            </div>
                        </div>
                        <div>
                            <div class="text-xs font-black uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                                Kontak WhatsApp
                            </div>
                            <div class="mt-1 font-mono font-bold">
                                {{ $venue_setting->contact_whatsapp ?: '-' }}
                            </div>
                        </div>
                        <div class="sm:col-span-2">
                            <div class="text-xs font-black uppercase tracking-wider text-zinc-500 dark:text-zinc-400">
                                Alamat Lengkap
                            </div>
                            <div class="mt-1 font-medium text-zinc-800 dark:text-zinc-200">
                                {{ $venue_setting->address }}
                            </div>
                        </div>
                    </div>
                @else
                    <p class="text-sm font-medium text-zinc-600 dark:text-zinc-300">
                        Profil venue belum diisi. Klik tombol Edit Pengaturan Venue untuk melengkapi lokasi dan jam operasional.
                    </p>
                @endif
            </div>

            <div class="lg:col-span-5 card-brutal p-6 space-y-4">
                <h2 class="font-display text-lg font-black uppercase border-b-2 border-black dark:border-zinc-700 pb-3">
                    Aksi Cepat CMS
                </h2>
                <div class="grid grid-cols-1 gap-3">
                    <a href="{{ route('admin.sport_categories.create') }}" class="btn-brutal-outline text-xs justify-between">
                        <span>+ Tambah Kategori Olahraga</span>
                        <span>&rarr;</span>
                    </a>
                    <a href="{{ route('admin.courts.create') }}" class="btn-brutal-outline text-xs justify-between">
                        <span>+ Tambah Unit Lapangan</span>
                        <span>&rarr;</span>
                    </a>
                    <a href="{{ route('admin.payment_methods.create') }}" class="btn-brutal-outline text-xs justify-between">
                        <span>+ Tambah Metode Pembayaran</span>
                        <span>&rarr;</span>
                    </a>
                </div>
            </div>
        </div>

        {{-- Tabel Booking Terbaru --}}
        <div class="card-brutal overflow-hidden">
            <div class="px-6 py-4 border-b-2 border-black dark:border-zinc-700 bg-brutal_tint dark:bg-brutal_dark flex items-center justify-between">
                <h2 class="font-display text-base font-black uppercase tracking-wide">
                    5 Transaksi Booking Terbaru
                </h2>
                @if (Route::has('admin.bookings.index'))
                    <a href="{{ route('admin.bookings.index') }}" class="text-xs font-black uppercase underline hover:text-manor_teal">
                        Lihat Semua
                    </a>
                @endif
            </div>

            @if ($recent_bookings->isEmpty())
                <div class="p-8 text-center text-sm font-bold text-zinc-600 dark:text-zinc-400">
                    Belum ada transaksi booking yang masuk.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b-2 border-black dark:border-zinc-700 bg-zinc-100 dark:bg-zinc-900 text-xs font-black uppercase tracking-wider">
                                <th class="px-5 py-3">Invoice</th>
                                <th class="px-5 py-3">Penyewa</th>
                                <th class="px-5 py-3">Lapangan</th>
                                <th class="px-5 py-3">Jadwal</th>
                                <th class="px-5 py-3">Total</th>
                                <th class="px-5 py-3">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-black/15 dark:divide-zinc-800">
                            @foreach ($recent_bookings as $booking)
                                <tr>
                                    <td class="px-5 py-3.5 font-mono font-bold">{{ $booking->invoice_code }}</td>
                                    <td class="px-5 py-3.5 font-bold">{{ $booking->user?->name ?? '-' }}</td>
                                    <td class="px-5 py-3.5">{{ $booking->court?->court_name ?? '-' }}</td>
                                    <td class="px-5 py-3.5 font-mono text-xs">
                                        {{ $booking->booking_date?->format('d/m/Y') }} ({{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }})
                                    </td>
                                    <td class="px-5 py-3.5 font-mono font-bold">
                                        Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                    </td>
                                    <td class="px-5 py-3.5">
                                        <span class="badge-brutal bg-brutal_yellow text-black">
                                            {{ str_replace('_', ' ', $booking->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </div>
@endsection
