@extends($layout)

@section('title', 'Ganti Sandi (OTP) — Manor Booking Lapangan')
@section('page_title', 'Ganti Kata Sandi')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <span class="inline-block bg-black text-brutal_yellow px-2 py-0.5 text-[11px] font-black uppercase tracking-wider">
                KEAMANAN AKUN
            </span>
            <h1 class="mt-1 font-display text-2xl font-black uppercase tracking-tight">
                Ganti Kata Sandi (Kode OTP)
            </h1>
        </div>
    </div>
@endsection

@section('content')
    <div class="max-w-2xl space-y-6">
        {{-- Langkah 1: Kirim OTP ke Email Akun --}}
        <div class="card-brutal p-6 space-y-4 bg-brutal_tint dark:bg-brutal_card_dark">
            <div class="flex items-center gap-2">
                <span class="bg-black text-brutal_yellow px-2 py-0.5 text-[10px] font-black uppercase tracking-wider">
                    LANGKAH 1
                </span>
                <h2 class="font-display text-base font-black uppercase">
                    Kirim 6-Digit Kode OTP ke Email Anda
                </h2>
            </div>

            <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300">
                Kode OTP verifikasi (berlaku 10 menit) akan dikirimkan ke alamat email akun Anda:
                <span class="font-mono font-black text-black dark:text-white">{{ $user->email }}</span>
            </p>

            <form method="POST" action="{{ route('otp.change_password.send') }}">
                @csrf
                <button type="submit" class="btn-brutal-dark text-xs">
                    Kirim Kode OTP ke Email Saya
                </button>
            </form>
        </div>

        {{-- Langkah 2: Input OTP & Sandi Baru --}}
        <div class="card-brutal p-6 sm:p-8 space-y-5">
            <div class="flex items-center gap-2 border-b-2 border-black dark:border-zinc-700 pb-3">
                <span class="bg-brutal_yellow text-black border border-black px-2 py-0.5 text-[10px] font-black uppercase tracking-wider">
                    LANGKAH 2
                </span>
                <h2 class="font-display text-base font-black uppercase">
                    Masukkan Kode OTP &amp; Sandi Baru
                </h2>
            </div>

            <form method="POST" action="{{ route('otp.change_password.update') }}" class="space-y-5">
                @csrf
                @method('PUT')

                <div>
                    <label for="otp_code" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                        Kode OTP (6 Digit) *
                    </label>
                    <input
                        id="otp_code"
                        type="text"
                        name="otp_code"
                        value="{{ old('otp_code') }}"
                        maxlength="6"
                        inputmode="numeric"
                        pattern="[0-9]{6}"
                        required
                        placeholder="000000"
                        class="input-brutal font-mono text-center text-lg font-black tracking-[0.35em]"
                    >
                    @error('otp_code')
                        <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div>
                        <label for="password" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                            Sandi Baru *
                        </label>
                        <input
                            id="password"
                            type="password"
                            name="password"
                            required
                            autocomplete="new-password"
                            placeholder="Min. 8 karakter"
                            class="input-brutal"
                        >
                        @error('password')
                            <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                            Konfirmasi Sandi Baru *
                        </label>
                        <input
                            id="password_confirmation"
                            type="password"
                            name="password_confirmation"
                            required
                            autocomplete="new-password"
                            placeholder="Ulangi sandi baru"
                            class="input-brutal"
                        >
                        @error('password_confirmation')
                            <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="btn-brutal-yellow text-xs sm:text-sm">
                        Simpan Sandi Baru
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
