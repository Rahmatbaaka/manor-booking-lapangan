@extends('layouts.admin_layout')

@section('title', 'Kelola & Verifikasi Booking — CMS Admin')
@section('page_title', 'Kelola Booking')

@section('content')
    <div class="space-y-6">
        {{-- Filter Status & Pencarian --}}
        <div class="card-brutal p-5 space-y-4">
            <div class="flex flex-wrap items-center gap-2">
                @php
                    $tabs = [
                        '' => ['label' => 'Semua', 'count' => $status_counts['all']],
                        'waiting_verification' => ['label' => 'Menunggu Verifikasi', 'count' => $status_counts['waiting_verification']],
                        'approved' => ['label' => 'Approved', 'count' => $status_counts['approved']],
                        'pending_payment' => ['label' => 'Menunggu Bayar', 'count' => $status_counts['pending_payment']],
                        'rejected' => ['label' => 'Ditolak', 'count' => $status_counts['rejected']],
                        'expired' => ['label' => 'Expired', 'count' => $status_counts['expired']],
                    ];
                @endphp

                @foreach ($tabs as $status_key => $tab)
                    <a
                        href="{{ route('admin.bookings.index', array_filter(['status' => $status_key, 'q' => $search_query])) }}"
                        class="px-3 py-1.5 text-xs font-extrabold uppercase tracking-wider border-2 border-black dark:border-zinc-700 transition-all {{ ($selected_status ?? '') === $status_key ? 'bg-brutal_yellow text-black shadow-brutal_sm' : 'bg-white dark:bg-brutal_dark hover:bg-brutal_tint dark:hover:bg-zinc-800' }}"
                    >
                        {{ $tab['label'] }} ({{ $tab['count'] }})
                    </a>
                @endforeach
            </div>

            <form method="GET" action="{{ route('admin.bookings.index') }}" class="flex flex-wrap items-center gap-3">
                @if ($selected_status)
                    <input type="hidden" name="status" value="{{ $selected_status }}">
                @endif
                <input
                    type="text"
                    name="q"
                    value="{{ $search_query }}"
                    placeholder="Cari kode invoice atau nama penyewa..."
                    class="input-brutal max-w-sm text-sm py-2"
                >
                <button type="submit" class="btn-brutal-dark text-xs py-2.5 px-4">
                    Cari
                </button>
                @if ($search_query !== '' || $selected_status)
                    <a href="{{ route('admin.bookings.index') }}" class="btn-brutal-outline text-xs py-2.5 px-4">
                        Reset
                    </a>
                @endif
            </form>
        </div>

        {{-- Tabel Booking --}}
        <div class="card-brutal overflow-hidden">
            @if ($bookings->isEmpty())
                <div class="p-10 text-center text-sm font-bold text-zinc-600 dark:text-zinc-400">
                    Tidak ada data booking pada filter yang dipilih.
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b-2 border-black dark:border-zinc-700 bg-brutal_tint dark:bg-zinc-900 text-xs font-black uppercase tracking-wider">
                                <th class="px-5 py-3.5">Invoice</th>
                                <th class="px-5 py-3.5">Penyewa</th>
                                <th class="px-5 py-3.5">Lapangan &amp; Jadwal</th>
                                <th class="px-5 py-3.5">Total &amp; Metode</th>
                                <th class="px-5 py-3.5">Bukti Bayar</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-black/15 dark:divide-zinc-800">
                            @foreach ($bookings as $booking)
                                @php
                                    $status_badge = match ($booking->status) {
                                        'approved' => 'bg-emerald-300 text-black',
                                        'waiting_verification' => 'bg-brutal_yellow text-black',
                                        'pending_payment' => 'bg-manor_orange text-black',
                                        'rejected' => 'bg-red-400 text-black',
                                        default => 'bg-zinc-300 text-black',
                                    };
                                @endphp
                                <tr class="hover:bg-brutal_cream/70 dark:hover:bg-zinc-800/50">
                                    <td class="px-5 py-4 font-mono text-xs font-black">
                                        {{ $booking->invoice_code }}
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="font-black">{{ $booking->user?->name ?? '-' }}</div>
                                        <div class="font-mono text-xs text-zinc-600 dark:text-zinc-400">
                                            {{ $booking->user?->phone_number ?: $booking->user?->email }}
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="font-bold">{{ $booking->court?->court_name ?? '-' }}</div>
                                        <div class="font-mono text-xs text-zinc-600 dark:text-zinc-400">
                                            {{ $booking->booking_date?->format('d/m/Y') }} ({{ substr($booking->start_time, 0, 5) }}–{{ substr($booking->end_time, 0, 5) }})
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="font-mono font-black">
                                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                                        </div>
                                        <div class="text-xs font-bold text-manor_teal">
                                            {{ $booking->payment_method?->provider_name ?? 'Belum dipilih' }}
                                        </div>
                                    </td>
                                    <td class="px-5 py-4">
                                        @if ($booking->payment_proof_path)
                                            <span class="badge-brutal bg-emerald-200 text-black">ADA BUKTI</span>
                                        @else
                                            <span class="text-xs font-bold text-zinc-500">Belum unggah</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <span class="badge-brutal {{ $status_badge }}">
                                            {{ strtoupper(str_replace('_', ' ', $booking->status)) }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <a href="{{ route('admin.bookings.show', $booking) }}" class="btn-brutal-yellow text-xs py-1.5 px-3">
                                            Tinjau
                                        </a>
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
