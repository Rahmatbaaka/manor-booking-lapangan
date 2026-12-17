@extends('layouts.admin_layout')

@section('title', 'Tambah Blokir Jadwal — CMS Admin')
@section('page_title', 'Blokir Jadwal Baru')

@section('content')
    <div class="max-w-2xl">
        <div class="card-brutal p-6 sm:p-8 space-y-6">
            <form
                method="POST"
                action="{{ route('admin.unavailabilities.store') }}"
                x-data="{ reason: '{{ old('reason', '') }}' }"
                class="space-y-5"
            >
                @csrf

                <div>
                    <label for="court_id" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                        Target Unit Lapangan
                    </label>
                    <select id="court_id" name="court_id" class="input-brutal">
                        <option value="">-- SEMUA LAPANGAN (Blokir Seluruh Arena) --</option>
                        @foreach ($courts as $court)
                            <option value="{{ $court->id }}" {{ old('court_id') == $court->id ? 'selected' : '' }}>
                                [{{ strtoupper($court->sport_category?->name ?? 'UMUM') }}] {{ $court->court_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('court_id')
                        <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="unavailable_date" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                        Tanggal Blokir *
                    </label>
                    <input
                        id="unavailable_date"
                        type="date"
                        name="unavailable_date"
                        value="{{ old('unavailable_date', now()->toDateString()) }}"
                        required
                        class="input-brutal font-mono"
                    >
                    @error('unavailable_date')
                        <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-2.5">
                    <input
                        id="full_day"
                        type="checkbox"
                        name="full_day"
                        value="1"
                        {{ old('full_day') ? 'checked' : '' }}
                        class="h-4 w-4 border-2 border-black text-black focus:ring-0"
                    >
                    <label for="full_day" class="text-xs font-black uppercase tracking-wider cursor-pointer">
                        Blokir Seharian Penuh (otomatis mengikuti jam operasional tanggal tersebut)
                    </label>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="start_time" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                            Jam Mulai *
                        </label>
                        <select id="start_time" name="start_time" required class="input-brutal font-mono">
                            @foreach (array_slice($time_options, 0, -1) as $time_option)
                                <option value="{{ $time_option }}" {{ old('start_time', '08:00') === $time_option ? 'selected' : '' }}>
                                    {{ $time_option }} WIB
                                </option>
                            @endforeach
                        </select>
                        @error('start_time')
                            <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="end_time" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                            Jam Selesai *
                        </label>
                        <select id="end_time" name="end_time" required class="input-brutal font-mono">
                            @foreach (array_slice($time_options, 1) as $time_option)
                                <option value="{{ $time_option }}" {{ old('end_time', '12:00') === $time_option ? 'selected' : '' }}>
                                    {{ $time_option }} WIB
                                </option>
                            @endforeach
                        </select>
                        @error('end_time')
                            <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="space-y-2">
                    <label for="reason" class="block text-xs font-black uppercase tracking-wider">
                        Alasan / Nama Kegiatan *
                    </label>
                    <div class="flex flex-wrap gap-2">
                        @foreach (['Kegiatan FIKK', 'Turnamen', 'Perawatan'] as $preset)
                            <button
                                type="button"
                                @click="reason = '{{ $preset }}'"
                                class="px-2.5 py-1 text-[11px] font-black uppercase border-2 border-black dark:border-zinc-600 bg-brutal_tint dark:bg-brutal_dark hover:bg-brutal_yellow hover:text-black transition-all"
                            >
                                + {{ $preset }}
                            </button>
                        @endforeach
                    </div>
                    <input
                        id="reason"
                        type="text"
                        name="reason"
                        x-model="reason"
                        placeholder="Contoh: Kegiatan FIKK, Turnamen, Perawatan"
                        required
                        class="input-brutal"
                    >
                    @error('reason')
                        <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="pt-3 flex items-center gap-3">
                    <button type="submit" class="btn-brutal-yellow text-xs">
                        Simpan Blokir Jadwal
                    </button>
                    <a href="{{ route('admin.unavailabilities.index') }}" class="btn-brutal-outline text-xs">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
