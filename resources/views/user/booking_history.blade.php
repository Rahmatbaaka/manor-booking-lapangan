@extends('layouts.user_layout')

@section('title', 'Riwayat Booking — Manor Booking Lapangan')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <span class="inline-block bg-black text-brutal_yellow px-2 py-0.5 text-[11px] font-black uppercase tracking-wider">
                TRANSAKSI SAYA
            </span>
            <h1 class="mt-1 font-display text-2xl font-black uppercase tracking-tight">
                Riwayat &amp; Status Booking
            </h1>
        </div>
        <a href="{{ route('user.bookings.create') }}" class="btn-brutal-dark text-xs">
            + Buat Booking Baru
        </a>
    </div>
@endsection

@section('content')
    <div class="space-y-6">
        @if ($bookings->isEmpty())
            <div class="card-brutal p-10 text-center space-y-4">
                <h2 class="font-display text-xl font-black uppercase">Belum Ada Riwayat Booking</h2>
                <p class="text-sm font-medium text-zinc-600 dark:text-zinc-400">
                    Anda belum pernah melakukan reservasi lapangan. Silakan pilih unit lapangan dan jadwal main Anda sekarang.
                </p>
                <a href="{{ route('user.bookings.create') }}" class="btn-brutal-yellow text-xs">
                    Pesan Lapangan Sekarang
                </a>
            </div>
        @else
            <div class="space-y-4">
                @foreach ($bookings as $booking)
                    @php
                        $status_badge = match ($booking->status) {
                            'approved' => 'bg-emerald-300 text-black',
                            'waiting_verification' => 'bg-brutal_yellow text-black',
                            'pending_payment' => 'bg-manor_orange text-black',
                            'rejected' => 'bg-red-400 text-black',
                            default => 'bg-zinc-300 text-black',
                        };

                        $status_label = match ($booking->status) {
                            'approved' => 'APPROVED / LUNAS',
                            'waiting_verification' => 'MENUNGGU VERIFIKASI ADMIN',
                            'pending_payment' => 'MENUNGGU PEMBAYARAN',
                            'rejected' => 'DITOLAK ADMIN',
                            default => 'KADALUWARSA (EXPIRED)',
                        };
                    @endphp

                    <div class="card-brutal p-5 sm:p-6 flex flex-col lg:flex-row lg:items-center justify-between gap-5">
                        <div class="space-y-2.5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="font-mono text-xs font-black bg-black text-brutal_yellow px-2.5 py-1">
                                    {{ $booking->invoice_code }}
                                </span>
                                <span class="badge-brutal {{ $status_badge }}">
                                    {{ $status_label }}
                                </span>
                                @if ($booking->payment_method)
                                    <span class="badge-brutal bg-white dark:bg-brutal_dark text-black dark:text-white">
                                        {{ $booking->payment_method->provider_name }}
                                    </span>
                                @endif
                            </div>

                            <h3 class="font-display text-lg font-black uppercase">
                                {{ $booking->court?->court_name ?? '-' }}
                                <span class="text-xs font-extrabold text-manor_teal ml-1">
                                    ({{ $booking->court?->sport_category?->name ?? '-' }})
                                </span>
                            </h3>

                            <div class="flex flex-wrap items-center gap-4 text-xs sm:text-sm font-bold">
                                <span class="font-mono">
                                    Tanggal: {{ $booking->booking_date?->format('d/m/Y') }}
                                </span>
                                <span class="font-mono">
                                    Jam: {{ substr($booking->start_time, 0, 5) }} – {{ substr($booking->end_time, 0, 5) }} WIB ({{ $booking->duration_hours }} jam)
                                </span>
                                <span class="font-mono text-black dark:text-brutal_yellow font-black">
                                    Total: Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                </span>
                            </div>

                            @if ($booking->admin_note)
                                <div class="border-2 border-black dark:border-zinc-700 bg-brutal_tint dark:bg-brutal_dark px-3 py-2 text-xs font-bold">
                                    <span class="uppercase font-black">Catatan Admin:</span> {{ $booking->admin_note }}
                                </div>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
                            @if ($booking->status === 'pending_payment')
                                <a href="{{ route('user.bookings.payment', $booking) }}" class="btn-brutal-yellow text-xs py-2 px-4">
                                    Bayar &amp; Upload Bukti
                                </a>
                            @elseif ($booking->status === 'waiting_verification')
                                <a href="{{ route('user.bookings.payment', $booking) }}" class="btn-brutal-outline text-xs py-2 px-4">
                                    Lihat Bukti Bayar
                                </a>
                            @elseif ($booking->status === 'approved')
                                <a href="{{ route('user.bookings.download_receipt', $booking) }}" class="btn-brutal-yellow text-xs py-2 px-4">
                                    Unduh Struk PDF
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
