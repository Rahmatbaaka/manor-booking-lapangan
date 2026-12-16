@extends('layouts.admin_layout')

@section('title', 'Kategori Lapangan — CMS Admin')
@section('page_title', 'Kategori Olahraga')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <h2 class="font-display text-xl font-black uppercase">Daftar Kategori Lapangan</h2>
                <p class="text-sm font-medium text-zinc-600 dark:text-zinc-300">
                    Kelola jenis olahraga (misal: Basket, Futsal, Badminton) secara dinamis tanpa mengubah kode.
                </p>
            </div>
            <a href="{{ route('admin.sport_categories.create') }}" class="btn-brutal-yellow text-xs shrink-0">
                + Tambah Kategori
            </a>
        </div>

        <div class="card-brutal overflow-hidden">
            @if ($sport_categories->isEmpty())
                <div class="p-10 text-center space-y-3">
                    <p class="font-bold text-zinc-600 dark:text-zinc-400">Belum ada kategori lapangan.</p>
                    <a href="{{ route('admin.sport_categories.create') }}" class="btn-brutal-yellow text-xs">
                        Tambah Kategori Pertama
                    </a>
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="w-full text-left border-collapse text-sm">
                        <thead>
                            <tr class="border-b-2 border-black dark:border-zinc-700 bg-brutal_tint dark:bg-zinc-900 text-xs font-black uppercase tracking-wider">
                                <th class="px-5 py-3.5">Nama Kategori</th>
                                <th class="px-5 py-3.5">Slug</th>
                                <th class="px-5 py-3.5">Jumlah Unit</th>
                                <th class="px-5 py-3.5">Status</th>
                                <th class="px-5 py-3.5 text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y-2 divide-black/15 dark:divide-zinc-800">
                            @foreach ($sport_categories as $category)
                                <tr class="hover:bg-brutal_cream/70 dark:hover:bg-zinc-800/50">
                                    <td class="px-5 py-4">
                                        <div class="font-black uppercase">{{ $category->name }}</div>
                                        @if ($category->description)
                                            <div class="mt-0.5 text-xs text-zinc-600 dark:text-zinc-400 line-clamp-1">
                                                {{ $category->description }}
                                            </div>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 font-mono text-xs font-bold">{{ $category->slug }}</td>
                                    <td class="px-5 py-4 font-mono font-bold">{{ $category->courts_count }} unit</td>
                                    <td class="px-5 py-4">
                                        @if ($category->is_active)
                                            <span class="badge-brutal bg-emerald-300 text-black">AKTIF</span>
                                        @else
                                            <span class="badge-brutal bg-zinc-300 text-black">NONAKTIF</span>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="flex items-center justify-end gap-2">
                                            <a href="{{ route('admin.sport_categories.edit', $category) }}" class="btn-brutal-outline text-xs py-1.5 px-3">
                                                Edit
                                            </a>
                                            <form
                                                method="POST"
                                                action="{{ route('admin.sport_categories.destroy', $category) }}"
                                                onsubmit="return confirm('Yakin ingin menghapus kategori {{ addslashes($category->name) }}? Semua unit lapangan di bawahnya juga akan terhapus.');"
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
