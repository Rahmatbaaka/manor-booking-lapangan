@extends('layouts.admin_layout')

@section('title', 'Tambah Kategori — CMS Admin')
@section('page_title', 'Tambah Kategori Olahraga')

@section('content')
    <div class="max-w-2xl">
        <div class="card-brutal p-6 sm:p-8 space-y-6">
            <form method="POST" action="{{ route('admin.sport_categories.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                        Nama Kategori Olahraga *
                    </label>
                    <input
                        id="name"
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Contoh: Basket, Futsal, Badminton"
                        required
                        class="input-brutal"
                    >
                    @error('name')
                        <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="slug" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                        Slug URL (Opsional — Otomatis dari Nama jika kosong)
                    </label>
                    <input
                        id="slug"
                        type="text"
                        name="slug"
                        value="{{ old('slug') }}"
                        placeholder="contoh: basket"
                        class="input-brutal font-mono"
                    >
                    @error('slug')
                        <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                        Deskripsi Singkat
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        class="input-brutal"
                    >{{ old('description') }}</textarea>
                    @error('description')
                        <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3">
                    <input
                        id="is_active"
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', true) ? 'checked' : '' }}
                        class="h-5 w-5 border-2 border-black text-brutal_yellow focus:ring-0"
                    >
                    <label for="is_active" class="text-xs font-black uppercase tracking-wider">
                        Aktifkan kategori agar tampil di katalog publik
                    </label>
                </div>

                <div class="pt-3 flex items-center gap-3">
                    <button type="submit" class="btn-brutal-yellow text-xs">
                        Simpan Kategori
                    </button>
                    <a href="{{ route('admin.sport_categories.index') }}" class="btn-brutal-outline text-xs">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
