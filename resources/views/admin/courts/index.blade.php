@extends('layouts.admin_layout')

@section('title', 'Unit Lapangan — CMS Admin')
@section('page_title', 'Unit Lapangan')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-display text-xl font-black uppercase">Daftar Unit Lapangan</h2>
                <p class="text-sm font-medium text-zinc-600 dark:text-zinc-300">
                    Kelola unit lapangan per kategori, tarif sewa per jam, fasilitas, foto, dan status ketersediaan.
                </p>
            </div>
            <a href="{{ route('admin.courts.create') }}" class="btn-brutal-yellow text-xs shrink-0">
                + Tambah Unit Lapangan
            </a>
        </div>

        @if ($courts->isEmpty())
            <div class="card-brutal p-10 text-center space-y-3">
                <p class="font-bold text-zinc-600 dark:text-zinc-400">Belum ada unit lapangan terdaftar.</p>
                <a href="{{ route('admin.courts.create') }}" class="btn-brutal-yellow text-xs">
                    Tambah Unit Pertama
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach ($courts as $court)
                    <div class="card-brutal flex flex-col overflow-hidden">
                        {{-- Foto Lapangan --}}
                        <div class="relative h-48 border-b-2 border-black dark:border-zinc-700 bg-brutal_tint dark:bg-zinc-900 overflow-hidden">
                            @if ($court->image_path)
                                <img
                                    src="{{ Storage::url($court->image_path) }}"
                                    alt="{{ $court->court_name }}"
                                    class="h-full w-full object-cover"
                                >
                            @else
                                <div class="h-full w-full flex flex-col items-center justify-center p-4 text-center">
                                    <span class="font-display text-lg font-black uppercase text-zinc-500 dark:text-zinc-400">
                                        {{ $court->court_name }}
                                    </span>
                                    <span class="mt-1 text-xs font-bold uppercase text-zinc-400 dark:text-zinc-500">
                                        Belum ada foto lapangan
                                    </span>
                                </div>
                            @endif

                            <div class="absolute top-3 left-3 flex flex-wrap gap-2">
                                <span class="badge-brutal bg-manor_teal text-white">
                                    {{ $court->sport_category?->name ?? 'TANPA KATEGORI' }}
                                </span>
                            </div>

                            <div class="absolute top-3 right-3">
                                @if ($court->status === 'available')
                                    <span class="badge-brutal bg-emerald-300 text-black">AVAILABLE</span>
                                @else
                                    <span class="badge-brutal bg-manor_orange text-black">MAINTENANCE</span>
                                @endif
                            </div>
                        </div>

                        {{-- Info Unit --}}
                        <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                            <div class="space-y-2">
                                <h3 class="font-display text-lg font-black uppercase">
                                    {{ $court->court_name }}
                                </h3>
                                <div class="inline-block bg-brutal_yellow text-black border-2 border-black px-2.5 py-1 font-mono text-sm font-black">
                                    Rp {{ number_format($court->hourly_rate, 0, ',', '.') }} / JAM
                                </div>
                                @if ($court->facilities)
                                    <p class="text-xs font-medium text-zinc-700 dark:text-zinc-300 leading-relaxed pt-1">
                                        <span class="font-black uppercase">Fasilitas:</span> {{ $court->facilities }}
                                    </p>
                                @endif
                            </div>

                            <div class="pt-3 border-t-2 border-black/15 dark:border-zinc-700 flex items-center gap-2">
                                <a href="{{ route('admin.courts.edit', $court) }}" class="btn-brutal-outline text-xs py-2 flex-1">
                                    Edit
                                </a>
                                <form
                                    method="POST"
                                    action="{{ route('admin.courts.destroy', $court) }}"
                                    onsubmit="return confirm('Yakin ingin menghapus unit {{ addslashes($court->court_name) }}?');"
                                    class="flex-1"
                                >
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full inline-flex items-center justify-center bg-red-400 hover:bg-red-500 text-black font-extrabold uppercase text-xs border-2 border-black shadow-brutal_sm active:translate-x-[2px] active:translate-y-[2px] active:shadow-none py-2 px-3 transition-all">
                                        Hapus
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
