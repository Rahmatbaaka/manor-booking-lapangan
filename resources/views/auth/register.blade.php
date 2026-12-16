<x-guest-layout>
    <div class="space-y-6">
        <div class="space-y-2">
            <span class="badge-brutal bg-brutal_yellow text-black">DAFTAR AKUN</span>
            <h2 class="font-display text-2xl sm:text-3xl font-black uppercase tracking-tight">
                Buat Akun Penyewa
            </h2>
            <p class="text-sm font-medium text-zinc-600 dark:text-zinc-400">
                Daftar gratis untuk mulai menyewa lapangan di Manor Booking Lapangan.
            </p>
        </div>

        <form method="POST" action="{{ route('register') }}" class="space-y-5">
            @csrf

            <div>
                <label for="name" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                    Nama Lengkap *
                </label>
                <input
                    id="name"
                    type="text"
                    name="name"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    autocomplete="name"
                    placeholder="Nama sesuai identitas"
                    class="input-brutal"
                >
                <x-input-error :messages="$errors->get('name')" class="mt-1.5" />
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="email" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                        Email *
                    </label>
                    <input
                        id="email"
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        autocomplete="username"
                        placeholder="nama@email.com"
                        class="input-brutal"
                    >
                    <x-input-error :messages="$errors->get('email')" class="mt-1.5" />
                </div>

                <div>
                    <label for="phone_number" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                        Nomor WhatsApp
                    </label>
                    <input
                        id="phone_number"
                        type="text"
                        name="phone_number"
                        value="{{ old('phone_number') }}"
                        autocomplete="tel"
                        placeholder="0812xxxxxxxx"
                        class="input-brutal font-mono"
                    >
                    <x-input-error :messages="$errors->get('phone_number')" class="mt-1.5" />
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                <div>
                    <label for="password" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                        Password *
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
                        Konfirmasi Password *
                    </label>
                    <input
                        id="password_confirmation"
                        type="password"
                        name="password_confirmation"
                        required
                        autocomplete="new-password"
                        placeholder="Ulangi password"
                        class="input-brutal"
                    >
                    <x-input-error :messages="$errors->get('password_confirmation')" class="mt-1.5" />
                </div>
            </div>

            <button type="submit" class="btn-brutal-yellow w-full text-sm py-3">
                Daftar Sekarang &rarr;
            </button>
        </form>

        <div class="pt-5 border-t-2 border-black dark:border-zinc-700 text-sm font-bold flex flex-wrap items-center justify-between gap-3">
            <span class="text-zinc-600 dark:text-zinc-400">Sudah punya akun?</span>
            <a href="{{ route('login') }}" class="btn-brutal-outline text-xs py-2 px-4">
                Login di Sini
            </a>
        </div>
    </div>
</x-guest-layout>
