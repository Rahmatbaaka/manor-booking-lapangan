<x-guest-layout>
    <div class="space-y-6">
        <div class="space-y-2">
            <span class="badge-brutal bg-brutal_yellow text-black">MASUK AKUN</span>
            <h2 class="font-display text-2xl sm:text-3xl font-black uppercase tracking-tight">
                Login ke Manor
            </h2>
            <p class="text-sm font-medium text-zinc-600 dark:text-zinc-400">
                Masuk untuk memesan lapangan, mengunggah bukti bayar, dan mengunduh struk.
            </p>
        </div>

        <x-auth-session-status :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5">
            @csrf

            <div>
                <label for="email" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                    Email
                </label>
                <input
                    id="email"
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    autocomplete="username"
                    placeholder="nama@email.com"
                    class="input-brutal"
                >
                <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
            </div>

            <div x-data="{ show_password: false }">
                <label for="password" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                    Password
                </label>
                <div class="relative">
                    <input
                        id="password"
                        :type="show_password ? 'text' : 'password'"
                        type="password"
                        name="password"
                        required
                        autocomplete="current-password"
                        placeholder="••••••••"
                        class="input-brutal pr-20"
                    >
                    <button
                        type="button"
                        @click="show_password = !show_password"
                        class="absolute inset-y-0 right-0 px-3 text-[11px] font-black uppercase tracking-wider text-zinc-600 dark:text-zinc-300 hover:text-black dark:hover:text-white"
                        x-text="show_password ? 'Sembunyi' : 'Lihat'"
                    >Lihat</button>
                </div>
                <x-input-error :messages="$errors->get('password')" class="mt-1.5" />
            </div>

            <div class="flex flex-wrap items-center justify-between gap-3">
                <label for="remember_me" class="inline-flex items-center gap-2 cursor-pointer">
                    <input
                        id="remember_me"
                        type="checkbox"
                        name="remember"
                        class="h-4 w-4 border-2 border-black dark:border-zinc-600 dark:bg-brutal_dark text-black focus:ring-0"
                    >
                    <span class="text-xs font-bold uppercase tracking-wide">Ingat saya</span>
                </label>

                @if (Route::has('otp.forgot_password.create'))
                    <a href="{{ route('otp.forgot_password.create') }}" class="text-xs font-black uppercase underline underline-offset-2 hover:text-manor_teal">
                        Lupa password?
                    </a>
                @endif
            </div>

            <button type="submit" class="btn-brutal-yellow w-full text-sm py-3">
                Masuk Sekarang &rarr;
            </button>
        </form>

        @if (Route::has('register'))
            <div class="pt-5 border-t-2 border-black dark:border-zinc-700 text-sm font-bold flex flex-wrap items-center justify-between gap-3">
                <span class="text-zinc-600 dark:text-zinc-400">Belum punya akun?</span>
                <a href="{{ route('register') }}" class="btn-brutal-outline text-xs py-2 px-4">
                    Daftar Akun Baru
                </a>
            </div>
        @endif
    </div>
</x-guest-layout>
