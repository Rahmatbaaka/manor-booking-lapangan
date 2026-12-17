@extends('layouts.admin_layout')

@section('title', 'Verifikasi Booking '.$booking->invoice_code.' — CMS Admin')
@section('page_title', 'Verifikasi: '.$booking->invoice_code)

@section('content')
    @php
        $status_badge = match ($booking->status) {
            'approved' => 'bg-emerald-300 text-black',
            'waiting_verification' => 'bg-brutal_yellow text-black',
            'pending_payment' => 'bg-manor_orange text-black',
            'rejected' => 'bg-red-400 text-black',
            default => 'bg-zinc-300 text-black',
        };
    @endphp

    <div class="space-y-6">
        <div class="flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('admin.bookings.index') }}" class="btn-brutal-outline text-xs py-2 px-4">
                &larr; Kembali ke Daftar Booking
            </a>
            <span class="badge-brutal {{ $status_badge }}">
                STATUS: {{ strtoupper(str_replace('_', ' ', $booking->status)) }}
            </span>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-12 gap-6">
            {{-- Kiri: Detail Booking & Pratinjau Bukti Transfer --}}
            <div class="lg:col-span-7 space-y-6">
                <div class="card-brutal p-6 space-y-4">
                    <h2 class="font-display text-lg font-black uppercase border-b-2 border-black dark:border-zinc-700 pb-3">
                        Detail Transaksi &amp; Jadwal
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                        <div>
                            <div class="text-[11px] font-black uppercase text-zinc-500">Kode Invoice</div>
                            <div class="font-mono font-black">{{ $booking->invoice_code }}</div>
                        </div>
                        <div>
                            <div class="text-[11px] font-black uppercase text-zinc-500">Penyewa</div>
                            <div class="font-black">{{ $booking->user?->name ?? '-' }}</div>
                            <div class="font-mono text-xs text-zinc-600 dark:text-zinc-400">
                                {{ $booking->user?->email }}
                                @if ($booking->user?->phone_number)
                                    &bull; {{ $booking->user->phone_number }}
                                @endif
                            </div>
                        </div>
                        <div>
                            <div class="text-[11px] font-black uppercase text-zinc-500">Unit Lapangan</div>
                            <div class="font-black uppercase">
                                {{ $booking->court?->court_name ?? '-' }}
                                ({{ $booking->court?->sport_category?->name ?? '-' }})
                            </div>
                        </div>
                        <div>
                            <div class="text-[11px] font-black uppercase text-zinc-500">Tanggal &amp; Jam</div>
                            <div class="font-mono font-bold">
                                {{ $booking->booking_date?->format('d/m/Y') }} &bull;
                                {{ substr($booking->start_time, 0, 5) }} – {{ substr($booking->end_time, 0, 5) }} WIB
                                ({{ $booking->duration_hours }} jam)
                            </div>
                        </div>
                        <div>
                            <div class="text-[11px] font-black uppercase text-zinc-500">Metode Pembayaran</div>
                            <div class="font-bold">
                                {{ $booking->payment_method?->provider_name ?? 'Belum dipilih' }}
                                @if ($booking->payment_method?->account_number)
                                    <span class="font-mono text-xs">({{ $booking->payment_method->account_number }})</span>
                                @endif
                            </div>
                        </div>
                        <div>
                            <div class="text-[11px] font-black uppercase text-zinc-500">Total Pembayaran</div>
                            <div class="font-mono text-lg font-black text-black dark:text-brutal_yellow">
                                Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                            </div>
                            <div class="text-[11px] font-mono text-zinc-600 dark:text-zinc-400">
                                @if ($price_breakdown['day_hours'] > 0)
                                    Siang: {{ $price_breakdown['day_hours'] }}j &times; 75k
                                @endif
                                @if ($price_breakdown['day_hours'] > 0 && $price_breakdown['night_hours'] > 0)
                                    &bull;
                                @endif
                                @if ($price_breakdown['night_hours'] > 0)
                                    Malam: {{ $price_breakdown['night_hours'] }}j &times; 100k
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Pratinjau Bukti Transfer --}}
                <div class="card-brutal p-6 space-y-4">
                    <div class="flex items-center justify-between gap-2 border-b-2 border-black dark:border-zinc-700 pb-3">
                        <h2 class="font-display text-lg font-black uppercase">
                            Pratinjau Bukti Transfer
                        </h2>
                        @if ($booking->payment_proof_path)
                            <a
                                href="{{ Storage::url($booking->payment_proof_path) }}"
                                target="_blank"
                                rel="noopener noreferrer"
                                class="btn-brutal-outline text-xs py-1.5 px-3"
                            >
                                Buka Ukuran Penuh &rarr;
                            </a>
                        @endif
                    </div>

                    @if ($booking->payment_proof_path)
                        <div class="border-2 border-black dark:border-zinc-700 bg-brutal_cream dark:bg-brutal_dark p-3 flex justify-center">
                            <img
                                src="{{ Storage::url($booking->payment_proof_path) }}"
                                alt="Bukti Transfer {{ $booking->invoice_code }}"
                                class="max-h-[460px] w-auto object-contain border border-black"
                            >
                        </div>
                    @else
                        <div class="border-2 border-dashed border-black dark:border-zinc-600 p-8 text-center text-sm font-bold text-zinc-500">
                            Penyewa belum mengunggah bukti pembayaran.
                        </div>
                    @endif
                </div>
            </div>

            {{-- Kanan: Panel Verifikasi ACC / Tolak --}}
            <div class="lg:col-span-5 space-y-6">
                @if ($booking->status === 'waiting_verification')
                    {{-- Form ACC --}}
                    <div class="card-brutal p-6 space-y-4 bg-emerald-100 dark:bg-brutal_card_dark">
                        <span class="badge-brutal bg-emerald-300 text-black">VALIDASI PEMBAYARAN</span>
                        <h3 class="font-display text-lg font-black uppercase">
                            Setujui (ACC) Pesanan Ini
                        </h3>
                        <p class="text-xs font-bold text-zinc-700 dark:text-zinc-300">
                            Jika bukti transfer sesuai nominal, klik tombol di bawah untuk menyetujui pesanan dan membuka akses Struk PDF bagi penyewa.
                        </p>

                        <form method="POST" action="{{ route('admin.bookings.approve', $booking) }}" class="space-y-4">
                            @csrf
                            @method('PATCH')

                            <div>
                                <label for="approve_note" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                                    Catatan Admin (Opsional)
                                </label>
                                <textarea
                                    id="approve_note"
                                    name="admin_note"
                                    rows="2"
                                    placeholder="Contoh: Pembayaran terkonfirmasi masuk rekening."
                                    class="input-brutal text-sm"
                                >{{ old('admin_note') }}</textarea>
                            </div>

                            <button
                                type="submit"
                                class="w-full inline-flex items-center justify-center bg-emerald-400 hover:bg-emerald-500 text-black font-black uppercase tracking-wide border-2 border-black shadow-brutal active:translate-x-[2px] active:translate-y-[2px] active:shadow-none px-5 py-3 text-xs sm:text-sm transition-all"
                            >
                                ACC &amp; Terbitkan Struk Lunas
                            </button>
                        </form>
                    </div>

                    {{-- Form Tolak --}}
                    <div class="card-brutal p-6 space-y-4 bg-red-100 dark:bg-brutal_card_dark">
                        <span class="badge-brutal bg-red-400 text-black">TOLAK PEMBAYARAN</span>
                        <h3 class="font-display text-lg font-black uppercase">
                            Tolak Pesanan Ini
                        </h3>
                        <p class="text-xs font-bold text-zinc-700 dark:text-zinc-300">
                            Jika bukti transfer tidak valid atau nominal tidak sesuai, tolak pesanan disertai alasan agar slot jadwal kembali terbuka.
                        </p>

                        <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}" class="space-y-4">
                            @csrf
                            @method('PATCH')

                            <div>
                                <label for="reject_note" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                                    Alasan Penolakan *
                                </label>
                                <textarea
                                    id="reject_note"
                                    name="admin_note"
                                    rows="3"
                                    required
                                    placeholder="Contoh: Nominal transfer kurang atau gambar buram tidak terbaca."
                                    class="input-brutal text-sm"
                                >{{ old('admin_note') }}</textarea>
                                @error('admin_note')
                                    <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                                @enderror
                            </div>

                            <button
                                type="submit"
                                class="w-full inline-flex items-center justify-center bg-red-400 hover:bg-red-500 text-black font-black uppercase tracking-wide border-2 border-black shadow-brutal active:translate-x-[2px] active:translate-y-[2px] active:shadow-none px-5 py-3 text-xs sm:text-sm transition-all"
                            >
                                Tolak Pesanan &amp; Buka Slot
                            </button>
                        </form>
                    </div>
                @elseif ($booking->status === 'pending_payment')
                    <div class="card-brutal p-6 space-y-4">
                        <h3 class="font-display text-lg font-black uppercase">
                            Menunggu Pembayaran Penyewa
                        </h3>
                        <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300">
                            Penyewa belum mengunggah bukti transfer. Batas waktu pembayaran hingga
                            <span class="font-mono font-bold">{{ $booking->payment_deadline?->format('d/m/Y H:i') }} WIB</span>.
                        </p>

                        <form method="POST" action="{{ route('admin.bookings.reject', $booking) }}" class="space-y-3 pt-2 border-t-2 border-black dark:border-zinc-700">
                            @csrf
                            @method('PATCH')
                            <label for="reject_pending_note" class="block text-xs font-black uppercase tracking-wider">
                                Batalkan / Tolak Paksa (Wajib isi alasan)
                            </label>
                            <textarea id="reject_pending_note" name="admin_note" rows="2" required class="input-brutal text-sm"></textarea>
                            <button type="submit" class="w-full bg-red-400 hover:bg-red-500 text-black font-black uppercase border-2 border-black shadow-brutal_sm py-2.5 text-xs">
                                Tolak &amp; Batalkan Slot
                            </button>
                        </form>
                    </div>
                @else
                    <div class="card-brutal p-6 space-y-4">
                        <h3 class="font-display text-lg font-black uppercase">
                            Hasil Verifikasi
                        </h3>
                        <div class="space-y-2 text-sm">
                            <div>
                                <span class="font-bold text-zinc-600 dark:text-zinc-400">Status:</span>
                                <span class="font-black uppercase ml-1">{{ strtoupper($booking->status) }}</span>
                            </div>
                            <div>
                                <span class="font-bold text-zinc-600 dark:text-zinc-400">Diverifikasi oleh:</span>
                                <span class="font-bold ml-1">{{ $booking->verifier?->name ?? '-' }}</span>
                            </div>
                            <div>
                                <span class="font-bold text-zinc-600 dark:text-zinc-400">Waktu Verifikasi:</span>
                                <span class="font-mono font-bold ml-1">
                                    {{ $booking->verified_at ? $booking->verified_at->format('d/m/Y H:i').' WIB' : '-' }}
                                </span>
                            </div>
                            @if ($booking->admin_note)
                                <div class="border-2 border-black dark:border-zinc-700 bg-brutal_tint dark:bg-brutal_dark p-3 text-xs font-bold">
                                    <span class="uppercase font-black">Catatan Admin:</span> {{ $booking->admin_note }}
                                </div>
                            @endif
                        </div>

                        @if ($booking->status === 'approved')
                            <a href="{{ route('admin.bookings.download_receipt', $booking) }}" class="btn-brutal-yellow text-xs w-full">
                                Unduh Struk PDF
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
