@extends('layouts.admin_layout')

@section('title', 'Edit Unit Lapangan — CMS Admin')
@section('page_title', 'Edit Unit: '.$court->court_name)

@section('content')
    <div class="max-w-2xl">
        <div class="card-brutal p-6 sm:p-8 space-y-6">
            <form
                method="POST"
                action="{{ route('admin.courts.update', $court) }}"
                enctype="multipart/form-data"
                x-data="{ preview_url: null }"
                class="space-y-5"
            >
                @csrf
                @method('PUT')

                <div>
                    <label for="sport_category_id" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                        Kategori Olahraga *
                    </label>
                    <select id="sport_category_id" name="sport_category_id" required class="input-brutal">
                        @foreach ($sport_categories as $category)
                            <option value="{{ $category->id }}" {{ old('sport_category_id', $court->sport_category_id) == $category->id ? 'selected' : '' }}>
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
                        value="{{ old('court_name', $court->court_name) }}"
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
                            value="{{ old('hourly_rate', $court->hourly_rate) }}"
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
                            <option value="available" {{ old('status', $court->status) === 'available' ? 'selected' : '' }}>
                                Available (Siap Disewa)
                            </option>
                            <option value="maintenance" {{ old('status', $court->status) === 'maintenance' ? 'selected' : '' }}>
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
                        class="input-brutal"
                    >{{ old('facilities', $court->facilities) }}</textarea>
                    @error('facilities')
                        <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="space-y-3">
                    <label for="image" class="block text-xs font-black uppercase tracking-wider">
                        Foto Lapangan (JPG, JPEG, PNG, WEBP — Maks. 2 MB)
                    </label>

                    @if ($court->image_path)
                        <div class="border-2 border-black dark:border-zinc-700 p-3 bg-brutal_cream dark:bg-brutal_dark space-y-2">
                            <div class="text-[11px] font-black uppercase tracking-wider">Foto Saat Ini:</div>
                            <img src="{{ Storage::url($court->image_path) }}" alt="{{ $court->court_name }}" class="h-40 w-64 object-cover border border-black">
                            <label class="flex items-center gap-2 pt-1 cursor-pointer">
                                <input type="checkbox" name="remove_image" value="1" class="h-4 w-4 border-2 border-black text-red-500 focus:ring-0">
                                <span class="text-xs font-bold text-red-600 dark:text-red-400">Hapus foto lapangan saat ini</span>
                            </label>
                        </div>
                    @endif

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
                        <div class="border-2 border-black dark:border-zinc-700 p-2 bg-brutal_cream dark:bg-brutal_dark inline-block">
                            <div class="text-[11px] font-black uppercase tracking-wider mb-1">Pratinjau Foto Baru:</div>
                            <img :src="preview_url" alt="Pratinjau Foto Baru" class="h-40 w-64 object-cover border border-black">
                        </div>
                    </template>
                </div>

                <div class="pt-3 flex items-center gap-3">
                    <button type="submit" class="btn-brutal-yellow text-xs">
                        Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.courts.index') }}" class="btn-brutal-outline text-xs">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
