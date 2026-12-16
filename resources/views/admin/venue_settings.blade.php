@extends('layouts.admin_layout')

@section('title', 'Pengaturan Venue — CMS Admin')
@section('page_title', 'Profil & Lokasi Venue')

@section('content')
    <div class="max-w-3xl">
        <div class="card-brutal p-6 sm:p-8 space-y-6">
            <div class="border-b-2 border-black dark:border-zinc-700 pb-4">
                <span class="badge-brutal bg-brutal_yellow text-black">KONFIGURASI VENUE</span>
                <h2 class="mt-2 font-display text-xl font-black uppercase">
                    Informasi Tempat, Peta Lokasi &amp; Jam Operasional
                </h2>
                <p class="mt-1 text-sm font-medium text-zinc-600 dark:text-zinc-300">
                    Data ini ditampilkan secara langsung di halaman Beranda publik dan kop Struk Pembayaran PDF.
                </p>
            </div>

            <form method="POST" action="{{ route('admin.venue_settings.update') }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="venue_name" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                        Nama Venue / Arena Olahraga *
                    </label>
                    <input
                        id="venue_name"
                        type="text"
                        name="venue_name"
                        value="{{ old('venue_name', $venue_setting->venue_name) }}"
                        required
                        class="input-brutal"
                    >
                    @error('venue_name')
                        <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="description" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                        Deskripsi Singkat Venue
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        rows="3"
                        class="input-brutal"
                    >{{ old('description', $venue_setting->description) }}</textarea>
                    @error('description')
                        <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="address" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                        Alamat Lengkap *
                    </label>
                    <textarea
                        id="address"
                        name="address"
                        rows="3"
                        required
                        class="input-brutal"
                    >{{ old('address', $venue_setting->address) }}</textarea>
                    @error('address')
                        <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="google_maps_url" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                        Tautan Google Maps
                    </label>
                    <input
                        id="google_maps_url"
                        type="url"
                        name="google_maps_url"
                        value="{{ old('google_maps_url', $venue_setting->google_maps_url) }}"
                        placeholder="https://maps.google.com/?q=..."
                        class="input-brutal"
                    >
                    @error('google_maps_url')
                        <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="open_time" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                            Jam Buka Operasional *
                        </label>
                        <input
                            id="open_time"
                            type="time"
                            name="open_time"
                            value="{{ old('open_time', substr((string) $venue_setting->open_time, 0, 5)) }}"
                            required
                            class="input-brutal font-mono"
                        >
                        @error('open_time')
                            <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="close_time" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                            Jam Tutup Operasional *
                        </label>
                        <input
                            id="close_time"
                            type="time"
                            name="close_time"
                            value="{{ old('close_time', substr((string) $venue_setting->close_time, 0, 5)) }}"
                            required
                            class="input-brutal font-mono"
                        >
                        @error('close_time')
                            <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div>
                    <label for="contact_whatsapp" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                        Nomor Kontak WhatsApp Admin
                    </label>
                    <input
                        id="contact_whatsapp"
                        type="text"
                        name="contact_whatsapp"
                        value="{{ old('contact_whatsapp', $venue_setting->contact_whatsapp) }}"
                        placeholder="6281234567890"
                        class="input-brutal font-mono"
                    >
                    @error('contact_whatsapp')
                        <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-3 flex items-center gap-3">
                    <button type="submit" class="btn-brutal-yellow text-xs">
                        Simpan Pengaturan Venue
                    </button>
                    <a href="{{ route('admin.dashboard') }}" class="btn-brutal-outline text-xs">
                        Kembali
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
