@extends('layouts.admin_layout')

@section('title', 'Metode Pembayaran — CMS Admin')
@section('page_title', 'Metode Pembayaran')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-display text-xl font-black uppercase">Daftar Rekening &amp; E-Wallet</h2>
                <p class="text-sm font-medium text-zinc-600 dark:text-zinc-300">
                    Kelola pilihan metode pembayaran (Transfer Bank, GoPay, ShopeePay) yang tampil saat penyewa membayar booking.
                </p>
            </div>
            <a href="{{ route('admin.payment_methods.create') }}" class="btn-brutal-yellow text-xs shrink-0">
                + Tambah Metode Pembayaran
            </a>
        </div>

        <div class="card-brutal overflow-hidden">
            @if ($payment_methods->isEmpty())
                <div class="p-10 text-center space-y-3">
                    <p class="font-bold text-zinc-600 dark:text-zinc-400">Belum ada metode pembayaran.</p>
                    <a href="{{ route('admin.payment_methods.create') }}" class="btn-brutal-yellow text-xs">
                        Tambah Metode Pertama
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b-2 border-black dark:border-zinc-700 bg-brutal_tint dark:bg-zinc-900 text-xs font-black uppercase tracking-wider">
                                <th class="px-5 py-3.5">Provider / Bank</th>
                                <th class="px-5 py-3.5">No. Rekening / E-Wallet</th>
                                <th class="px-5 py-3.5">Atas Nama</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-black/15 dark:divide-zinc-800">
                            @foreach ($payment_methods as $method)
                                <tr class="hover:bg-brutal_cream/70 dark:hover:bg-zinc-800/50">
                                    <td class="px-5 py-4 font-black uppercase">{{ $method->provider_name }}</td>
                                    <td class="px-5 py-4 font-mono font-bold">{{ $method->account_number }}</td>
                                    <td class="px-5 py-4 font-bold">{{ $method->account_holder_name }}</td>
                                    <td class="px-5 py-4">
                                        @if ($method->is_active)
                                            <span class="badge-brutal bg-emerald-300 text-black">AKTIF</span>
                                        @else
                                            <span class="badge-brutal bg-zinc-300 text-black">NONAKTIF</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.payment_methods.edit', $method) }}" class="btn-brutal-outline text-xs py-1.5 px-3">
                                                Edit
                                            </a>
                                            <form
                                                method="POST"
                                                action="{{ route('admin.payment_methods.destroy', $method) }}"
                                                onsubmit="return confirm('Yakin ingin menghapus metode {{ addslashes($method->provider_name) }}?');"
                                            >
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="inline-flex items-center justify-center bg-red-400 hover:bg-red-500 text-black font-extrabold uppercase text-xs border-2 border-black shadow-brutal_sm active:translate-x-[2px] active:translate-y-[2px] active:shadow-none py-1.5 px-3 transition-all">
                                                    Hapus
                                                </button>
                                            </form>
                                        </div>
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
