@extends('layouts.admin_layout')

@section('title', 'Blokir Jadwal & Kegiatan — CMS Admin')
@section('page_title', 'Ketersediaan & Blokir Jadwal')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-display text-xl font-black uppercase">Daftar Jadwal Diblokir</h2>
                <p class="text-sm font-medium text-zinc-600 dark:text-zinc-300">
                    Blokir slot jam tertentu (atau seluruh lapangan) untuk kegiatan FIKK, turnamen, atau perawatan arena.
                </p>
            </div>
            <a href="{{ route('admin.unavailabilities.create') }}" class="btn-brutal-yellow text-xs shrink-0">
                + Blokir Jadwal Baru
            </a>
        </div>

        <div class="card-brutal overflow-hidden">
            @if ($unavailabilities->isEmpty())
                <div class="p-10 text-center space-y-3">
                    <p class="font-bold text-zinc-600 dark:text-zinc-400">
                        Belum ada jadwal yang diblokir oleh Admin.
                    </p>
                    <a href="{{ route('admin.unavailabilities.create') }}" class="btn-brutal-yellow text-xs">
                        Tambah Blokir Jadwal
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b-2 border-black dark:border-zinc-700 bg-brutal_tint dark:bg-zinc-900 text-xs font-black uppercase tracking-wider">
                                <th class="px-5 py-3.5">Tanggal</th>
                                <th class="px-5 py-3.5">Rentang Jam</th>
                                <th class="px-5 py-3.5">Target Lapangan</th>
                                <th class="px-5 py-3.5">Alasan / Kegiatan</th>
                                <th class="px-5 py-3.5">Dibuat Oleh</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-black/15 dark:divide-zinc-800">
                            @foreach ($unavailabilities as $unavailability)
                                <tr class="hover:bg-brutal_cream/70 dark:hover:bg-zinc-800/50">
                                    <td class="px-5 py-4 font-mono font-bold">
                                        {{ $unavailability->unavailable_date?->format('d/m/Y') }}
                                    </td>
                                    <td class="px-5 py-4 font-mono font-black">
                                        {{ substr($unavailability->start_time, 0, 5) }} – {{ substr($unavailability->end_time, 0, 5) }} WIB
                                    </td>
                                    <td class="px-5 py-4">
                                        @if ($unavailability->court)
                                            <span class="badge-brutal bg-manor_teal text-white">
                                                {{ $unavailability->court->court_name }}
                                            </span>
                                        @else
                                            <span class="badge-brutal bg-brutal_yellow text-black">
                                                SEMUA LAPANGAN
                                            </span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 font-bold">
                                        {{ $unavailability->reason }}
                                    </td>
                                    <td class="px-5 py-4 text-xs font-bold text-zinc-600 dark:text-zinc-400">
                                        {{ $unavailability->creator?->name ?? '-' }}
                                    </td>
                                    <td class="px-5 py-4 text-right">
                                        <form
                                            method="POST"
                                            action="{{ route('admin.unavailabilities.destroy', $unavailability) }}"
                                            onsubmit="return confirm('Hapus blokir jadwal ini dan buka kembali slotnya?');"
                                            class="inline-block"
                                        >
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="inline-flex items-center justify-center bg-red-400 hover:bg-red-500 text-black font-extrabold uppercase text-xs border-2 border-black shadow-brutal_sm active:translate-x-[2px] active:translate-y-[2px] active:shadow-none py-1.5 px-3 transition-all">
                                                Hapus
                                            </button>
                                        </form>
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
