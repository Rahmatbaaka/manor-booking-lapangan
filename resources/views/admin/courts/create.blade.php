@extends('layouts.admin_layout')

@section('title', 'Tambah Unit Lapangan — CMS Admin')
@section('page_title', 'Tambah Unit Lapangan')

@section('content')
    <div class="max-w-2xl">
        <div class="card-brutal p-6 sm:p-8 space-y-6">
            @if ($sport_categories->isEmpty())
                <div class="border-2 border-black bg-brutal_yellow text-black p-4 font-bold text-sm space-y-2">
                    <p>Anda belum memiliki Kategori Olahraga. Silakan buat kategori terlebih dahulu sebelum menambahkan unit lapangan.</p>
                    <a href="{{ route('admin.sport_categories.create') }}" class="btn-brutal-dark text-xs">
                        + Buat Kategori Olahraga
                    </a>
                </div>
            @else
                <form
                    method="POST"
                    action="{{ route('admin.courts.store') }}"
                    enctype="multipart/form-data"
                    x-data="{ preview_url: null }"
                    class="space-y-5"
                >
                    @csrf

                    <div>
                        <label for="sport_category_id" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                            Kategori Olahraga *
                        </label>
                        <select id="sport_category_id" name="sport_category_id" required class="input-brutal">
                            <option value="">-- Pilih Kategori --</option>
                            @foreach ($sport_categories as $category)
                                <option value="{{ $category->id }}" {{ old('sport_category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }} {{ $category->is_active ? '' : '(Nonaktif)' }}
                                </option>
                            @endforeach
                        </select>
                        @error('sport_category_id')
                            <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="court_name" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                            Nama Unit Lapangan *
                        </label>
                        <input
                            id="court_name"
                            type="text"
                            name="court_name"
                            value="{{ old('court_name') }}"
                            placeholder="Contoh: Lapangan Basket C"
                            required
                            class="input-brutal"
                        >
                        @error('court_name')
                            <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                        <div>
                            <label for="hourly_rate" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                                Tarif Sewa per Jam (Rp) *
                            </label>
                            <input
                                id="hourly_rate"
                                type="number"
                                name="hourly_rate"
                                min="1000"
                                step="1000"
                                value="{{ old('hourly_rate', 100000) }}"
                                required
                                class="input-brutal font-mono"
                            >
                            @error('hourly_rate')
                                <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="status" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                                Status Unit *
                            </label>
                            <select id="status" name="status" required class="input-brutal">
                                <option value="available" {{ old('status', 'available') === 'available' ? 'selected' : '' }}>
                                    Available (Siap Disewa)
                                </option>
                                <option value="maintenance" {{ old('status') === 'maintenance' ? 'selected' : '' }}>
                                    Maintenance (Perawatan)
                                </option>
                            </select>
                            @error('status')
                                <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div>
                        <label for="facilities" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                            Fasilitas Lapangan
                        </label>
                        <textarea
                            id="facilities"
                            name="facilities"
                            rows="3"
                            placeholder="Contoh: Ring Standar FIBA, Papan Skor Digital, Lampu Sorot LED"
                            class="input-brutal"
                        >{{ old('facilities') }}</textarea>
                        @error('facilities')
                            <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="image" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                            Foto Lapangan (JPG, JPEG, PNG, WEBP — Maks. 2 MB)
                        </label>
                        <input
                            id="image"
                            type="file"
                            name="image"
                            accept=".jpg,.jpeg,.png,.webp"
                            @change="const file = $event.target.files[0]; preview_url = file ? URL.createObjectURL(file) : null;"
                            class="input-brutal file:mr-4 file:py-1.5 file:px-3 file:border-2 file:border-black file:bg-brutal_yellow file:text-black file:font-extrabold file:text-xs file:uppercase"
                        >
                        @error('image')
                            <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror

                        <template x-if="preview_url">
                            <div class="mt-3 border-2 border-black dark:border-zinc-700 p-2 bg-brutal_cream dark:bg-brutal_dark inline-block">
                                <img :src="preview_url" alt="Pratinjau Foto Lapangan" class="h-40 w-64 object-cover border border-black">
                            </div>
                        </template>
                    </div>

                    <div class="pt-3 flex items-center gap-3">
                        <button type="submit" class="btn-brutal-yellow text-xs">
                            Simpan Unit Lapangan
                        </button>
                        <a href="{{ route('admin.courts.index') }}" class="btn-brutal-outline text-xs">
                            Batal
                        </a>
                    </div>
                </form>
            @endif
        </div>
    </div>
@endsection
