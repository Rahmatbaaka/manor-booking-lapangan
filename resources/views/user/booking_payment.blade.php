@extends('layouts.user_layout')

@section('title', 'Pembayaran Booking '.$booking->invoice_code.' — Manor Booking Lapangan')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <span class="inline-block bg-black text-brutal_yellow px-2 py-0.5 text-[11px] font-black uppercase tracking-wider font-mono">
                {{ $booking->invoice_code }}
            </span>
            <h1 class="mt-1 font-display text-2xl font-black uppercase tracking-tight">
                Pembayaran &amp; Upload Bukti Transfer
            </h1>
        </div>
        <a href="{{ route('user.bookings.index') }}" class="btn-brutal-dark text-xs">
            &larr; Riwayat Booking
        </a>
    </div>
@endsection

@section('content')
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8">
        {{-- Detail Pesanan --}}
        <div class="lg:col-span-5 space-y-6">
            <div class="card-brutal p-6 space-y-4">
                <div class="border-b-2 border-black dark:border-zinc-700 pb-3 flex items-center justify-between gap-2">
                    <span class="badge-brutal bg-manor_teal text-white">
                        {{ strtoupper($booking->court?->sport_category?->name ?? 'UMUM') }}
                    </span>
                    <span class="badge-brutal bg-brutal_yellow text-black">
                        {{ strtoupper(str_replace('_', ' ', $booking->status)) }}
                    </span>
                </div>

                <div class="space-y-2.5 text-sm">
                    <div class="flex justify-between gap-2">
                        <span class="font-bold text-zinc-600 dark:text-zinc-400">Invoice</span>
                        <span class="font-mono font-black">{{ $booking->invoice_code }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="font-bold text-zinc-600 dark:text-zinc-400">Unit Lapangan</span>
                        <span class="font-black uppercase text-right">{{ $booking->court?->court_name }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="font-bold text-zinc-600 dark:text-zinc-400">Tanggal Main</span>
                        <span class="font-mono font-bold">{{ $booking->booking_date?->format('d/m/Y') }}</span>
                    </div>
                    <div class="flex justify-between gap-2">
                        <span class="font-bold text-zinc-600 dark:text-zinc-400">Jam Bermain</span>
                        <span class="font-mono font-bold">
                            {{ substr($booking->start_time, 0, 5) }} – {{ substr($booking->end_time, 0, 5) }} WIB ({{ $booking->duration_hours }} jam)
                        </span>
                    </div>
                </div>

                <div class="border-t-2 border-black dark:border-zinc-700 pt-4 bg-brutal_yellow text-black p-4 border-2 border-black space-y-2">
                    @if ($price_breakdown['day_hours'] > 0)
                        <div class="flex justify-between text-xs font-bold">
                            <span>Jam Siang ({{ $price_breakdown['day_hours'] }} jam &times; Rp 75.000)</span>
                            <span class="font-mono">Rp {{ number_format($price_breakdown['day_subtotal'], 0, ',', '.') }}</span>
                        </div>
                    @endif
                    @if ($price_breakdown['night_hours'] > 0)
                        <div class="flex justify-between text-xs font-bold">
                            <span>Jam Malam ({{ $price_breakdown['night_hours'] }} jam &times; Rp 100.000)</span>
                            <span class="font-mono">Rp {{ number_format($price_breakdown['night_subtotal'], 0, ',', '.') }}</span>
                        </div>
                    @endif
                    <div class="border-t border-black pt-2">
                        <div class="text-[11px] font-black uppercase tracking-wider">Total yang Harus Ditransfer</div>
                        <div class="mt-1 font-mono text-2xl font-black">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </div>
                    </div>
                </div>

                @if ($booking->status === 'pending_payment' && $booking->payment_deadline)
                    <div class="border-2 border-black bg-manor_orange text-black p-3 text-xs font-extrabold">
                        Batas Waktu Upload Bukti:
                        <span class="font-mono">{{ $booking->payment_deadline->format('d/m/Y H:i') }} WIB</span>
                    </div>
                @endif
            </div>
        </div>

        {{-- Pilihan Metode Pembayaran & Upload Bukti --}}
        <div class="lg:col-span-7">
            <div class="card-brutal p-6 sm:p-8 space-y-6">
                @if ($booking->status === 'pending_payment')
                    <form
                        method="POST"
                        action="{{ route('user.bookings.upload_payment', $booking) }}"
                        enctype="multipart/form-data"
                        x-data="{
                            selected_method: '{{ old('payment_method_id', $booking->payment_method_id ?? ($payment_methods->first()?->id ?? '')) }}',
                            preview_url: null
                        }"
                        class="space-y-6"
                    >
                        @csrf

                        <div>
                            <div class="text-xs font-black uppercase tracking-wider mb-3">
                                1. Pilih Metode Pembayaran (Bank / GoPay / ShopeePay) *
                            </div>

                            @if ($payment_methods->isEmpty())
                                <div class="border-2 border-black bg-red-300 text-black p-4 text-sm font-bold">
                                    Belum ada metode pembayaran aktif yang tersedia. Hubungi Admin venue.
                                </div>
                            @else
                                <div class="grid grid-cols-1 gap-3">
                                    @foreach ($payment_methods as $method)
                                        <label
                                            :class="selected_method == '{{ $method->id }}' ? 'bg-brutal_yellow text-black shadow-brutal_sm' : 'bg-brutal_cream dark:bg-brutal_dark hover:bg-brutal_tint dark:hover:bg-zinc-800'"
                                            class="border-2 border-black dark:border-zinc-700 p-4 cursor-pointer flex items-start gap-3 transition-all"
                                        >
                                            <input
                                                type="radio"
                                                name="payment_method_id"
                                                value="{{ $method->id }}"
                                                x-model="selected_method"
                                                required
                                                class="mt-1 h-4 w-4 border-2 border-black text-black focus:ring-0"
                                            >
                                            <div class="flex-1 min-w-0">
                                                <div class="font-display text-sm font-black uppercase">
                                                    {{ $method->provider_name }}
                                                </div>
                                                <div class="mt-1 font-mono text-base font-black">
                                                    {{ $method->account_number }}
                                                </div>
                                                <div class="text-xs font-bold opacity-85">
                                                    a.n. {{ $method->account_holder_name }}
                                                </div>
                                            </div>
                                        </label>
                                    @endforeach
                                </div>
                            @endif

                            @error('payment_method_id')
                                <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="payment_proof" class="block text-xs font-black uppercase tracking-wider mb-2">
                                2. Unggah Bukti Transfer (JPG, JPEG, PNG, WEBP — Maks. 2 MB) *
                            </label>
                            <input
                                id="payment_proof"
                                type="file"
                                name="payment_proof"
                                accept=".jpg,.jpeg,.png,.webp"
                                required
                                @change="const file = $event.target.files[0]; preview_url = file ? URL.createObjectURL(file) : null;"
                                class="input-brutal file:mr-4 file:py-1.5 file:px-3 file:border-2 file:border-black file:bg-brutal_yellow file:text-black file:font-extrabold file:text-xs file:uppercase"
                            >
                            @error('payment_proof')
                                <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror

                            <template x-if="preview_url">
                                <div class="mt-3 border-2 border-black dark:border-zinc-700 p-2 bg-brutal_cream dark:bg-brutal_dark inline-block">
                                    <div class="text-[11px] font-black uppercase tracking-wider mb-1">Pratinjau Bukti Transfer:</div>
                                    <img :src="preview_url" alt="Pratinjau Bukti Pembayaran" class="max-h-64 object-contain border border-black">
                                </div>
                            </template>
                        </div>

                        <div class="pt-2">
                            <button type="submit" class="btn-brutal-yellow text-xs sm:text-sm w-full sm:w-auto">
                                Kirim Bukti Pembayaran
                            </button>
                        </div>
                    </form>
                @else
                    <div class="space-y-4">
                        <h2 class="font-display text-lg font-black uppercase">
                            Status Pembayaran: {{ strtoupper(str_replace('_', ' ', $booking->status)) }}
                        </h2>

                        @if ($booking->payment_method)
                            <div class="border-2 border-black dark:border-zinc-700 p-4 bg-brutal_cream dark:bg-brutal_dark text-sm space-y-1">
                                <div class="font-black uppercase">{{ $booking->payment_method->provider_name }}</div>
                                <div class="font-mono font-bold">{{ $booking->payment_method->account_number }} (a.n. {{ $booking->payment_method->account_holder_name }})</div>
                            </div>
                        @endif

                        @if ($booking->payment_proof_path)
                            <div class="space-y-2">
                                <div class="text-xs font-black uppercase tracking-wider">Bukti Transfer Terunggah:</div>
                                <img
                                    src="{{ Storage::url($booking->payment_proof_path) }}"
                                    alt="Bukti Transfer {{ $booking->invoice_code }}"
                                    class="max-h-72 border-2 border-black dark:border-zinc-700 object-contain"
                                >
                            </div>
                        @endif

                        @if ($booking->status === 'approved')
                            <a href="{{ route('user.bookings.download_receipt', $booking) }}" class="btn-brutal-yellow text-xs">
                                Unduh Struk Pembayaran (PDF)
                            </a>
                        @endif
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection
