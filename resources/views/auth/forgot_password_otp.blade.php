<x-guest-layout>
    <div class="space-y-6">
        <div class="space-y-2">
            <span class="badge-brutal bg-brutal_yellow text-black">RESET SANDI OTP</span>
            <h2 class="font-display text-2xl sm:text-3xl font-black uppercase tracking-tight">
                Lupa Kata Sandi
            </h2>
            <p class="text-sm font-medium text-zinc-600 dark:text-zinc-400">
                Masukkan email akun Anda untuk menerima 6-digit kode OTP, lalu atur kata sandi baru.
            </p>
        </div>

        <x-auth-session-status :status="session('status')" />

        {{-- Langkah 1: Kirim Kode OTP ke Email --}}
        <div class="border-2 border-black dark:border-zinc-700 bg-brutal_tint dark:bg-brutal_dark p-4 sm:p-5 space-y-4">
            <div class="flex items-center gap-2">
                <span class="bg-black text-brutal_yellow px-2 py-0.5 text-[10px] font-black uppercase tracking-wider">
                    LANGKAH 1
                </span>
                <span class="text-xs font-black uppercase tracking-wider">
                    Kirim Kode OTP via Email
                </span>
            </div>

            <form method="POST" action="{{ route('otp.forgot_password.send') }}" class="space-y-3">
                @csrf

                <div>
                    <label for="send_email" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                        Email Terdaftar *
                    </label>
                    <div class="flex flex-col sm:flex-row gap-2.5">
                        <input
                            id="send_email"
                            type="email"
                            name="email"
                            value="{{ $reset_email }}"
                            required
                            autofocus
                            placeholder="nama@email.com"
                            class="input-brutal flex-1"
                        >
                        <button type="submit" class="btn-brutal-dark text-xs py-2.5 px-4 shrink-0">
                            Kirim OTP
                        </button>
                    </div>
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                </div>
            </form>
        </div>

        {{-- Langkah 2: Verifikasi OTP & Atur Sandi Baru --}}
        <div class="border-2 border-black dark:border-zinc-700 bg-white dark:bg-brutal_card_dark p-4 sm:p-5 space-y-4">
            <div class="flex items-center gap-2">
                <span class="bg-brutal_yellow text-black border border-black px-2 py-0.5 text-[10px] font-black uppercase tracking-wider">
                    LANGKAH 2
                </span>
                <span class="text-xs font-black uppercase tracking-wider">
                    Input 6-Digit OTP &amp; Sandi Baru
                </span>
            </div>

            <form method="POST" action="{{ route('otp.forgot_password.reset') }}" class="space-y-4">
                @csrf

                <div>
                    <label for="reset_email" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                        Email Akun *
                    </label>
                    <input
                        id="reset_email"
                        type="email"
                        name="email"
                        value="{{ $reset_email }}"
                        required
                        placeholder="nama@email.com"
                        class="input-brutal"
                    >
                </div>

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
                    <x-input-error :messages="$errors->get('otp_code')" class="mt-1.5" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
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
                        <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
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
                        <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
                    </div>
                </div>

                <button type="submit" class="btn-brutal-yellow w-full text-xs sm:text-sm py-3">
                    Verifikasi OTP &amp; Reset Sandi &rarr;
                </button>
            </form>
        </div>

        <div class="pt-3 border-t-2 border-black dark:border-zinc-700 flex items-center justify-between text-xs font-bold">
            <a href="{{ route('login') }}" class="btn-brutal-outline text-xs py-2 px-4">
                &larr; Kembali ke Login
            </a>
        </div>
    </div>
</x-guest-layout>
