<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.partials.head_assets')
</head>
<body class="min-h-screen flex flex-col bg-brutal_cream text-black dark:bg-brutal_dark dark:text-white">
    @php
        $home_url = Route::has('home') ? route('home') : url('/');
        $booking_create_url = Route::has('user.bookings.create') ? route('user.bookings.create') : $home_url.'#daftar-lapangan';
        $booking_history_url = Route::has('user.bookings.index') ? route('user.bookings.index') : route('dashboard');
        $profile_url = Route::has('profile.edit') ? route('profile.edit') : '#';
    @endphp

    {{-- Top Navbar User Panel --}}
    <header
        x-data="{ mobile_open: false }"
        class="sticky top-0 z-40 border-b-[3px] border-black dark:border-zinc-700 bg-white dark:bg-brutal_card_dark"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-20 items-center justify-between gap-4">
                {{-- Brand Logo --}}
                <a href="{{ $home_url }}" class="flex items-center gap-3 shrink-0 group">
                    <div class="bg-white border-2 border-black dark:border-zinc-700 p-1 shadow-brutal_sm dark:shadow-[2px_2px_0px_0px_#000000] transition-transform group-hover:-translate-y-0.5">
                        <img src="{{ asset('images/logos/logo_manor.webp') }}" alt="Logo Manor" class="h-10 w-10 object-contain">
                    </div>
                    <div>
                        <span class="block font-display text-xl font-black uppercase tracking-tight text-black dark:text-white leading-none">
                            MANOR
                        </span>
                        <span class="inline-block mt-1 bg-brutal_yellow text-black border border-black px-1.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider leading-none">
                            AREA PENYEWA
                        </span>
                    </div>
                </a>

                {{-- Navigasi User (Desktop) --}}
                <nav class="hidden lg:flex items-center gap-2">
                    <a
                        href="{{ $home_url }}"
                        class="px-3 py-2 text-xs font-extrabold uppercase tracking-wider border-2 {{ request()->routeIs('home') ? 'bg-brutal_yellow text-black border-black shadow-brutal_sm' : 'border-transparent hover:border-black dark:hover:border-zinc-500 hover:bg-brutal_tint dark:hover:bg-zinc-800' }} transition-all"
                    >
                        Beranda
                    </a>
                    <a
                        href="{{ $booking_create_url }}"
                        class="px-3 py-2 text-xs font-extrabold uppercase tracking-wider border-2 {{ request()->routeIs('user.bookings.create') ? 'bg-brutal_yellow text-black border-black shadow-brutal_sm' : 'border-transparent hover:border-black dark:hover:border-zinc-500 hover:bg-brutal_tint dark:hover:bg-zinc-800' }} transition-all"
                    >
                        Booking Lapangan
                    </a>
                    <a
                        href="{{ $booking_history_url }}"
                        class="px-3 py-2 text-xs font-extrabold uppercase tracking-wider border-2 {{ request()->routeIs('user.bookings.index', 'user.bookings.payment', 'dashboard') ? 'bg-brutal_yellow text-black border-black shadow-brutal_sm' : 'border-transparent hover:border-black dark:hover:border-zinc-500 hover:bg-brutal_tint dark:hover:bg-zinc-800' }} transition-all"
                    >
                        Riwayat Booking
                    </a>
                    <a
                        href="{{ $profile_url }}"
                        class="px-3 py-2 text-xs font-extrabold uppercase tracking-wider border-2 {{ request()->routeIs('profile.edit') ? 'bg-brutal_yellow text-black border-black shadow-brutal_sm' : 'border-transparent hover:border-black dark:hover:border-zinc-500 hover:bg-brutal_tint dark:hover:bg-zinc-800' }} transition-all"
                    >
                        Profil Saya
                    </a>
                    @if (Route::has('otp.change_password.create'))
                        <a
                            href="{{ route('otp.change_password.create') }}"
                            class="px-3 py-2 text-xs font-extrabold uppercase tracking-wider border-2 {{ request()->routeIs('otp.change_password.*') ? 'bg-brutal_yellow text-black border-black shadow-brutal_sm' : 'border-transparent hover:border-black dark:hover:border-zinc-500 hover:bg-brutal_tint dark:hover:bg-zinc-800' }} transition-all"
                        >
                            Ganti Sandi
                        </a>
                    @endif
                </nav>

                {{-- Kanan: Theme Toggle, Nama User & Logout --}}
                <div class="flex items-center gap-2.5">
                    <x-theme_toggle />

                    @auth
                        <div class="hidden sm:flex items-center gap-2 border-2 border-black dark:border-zinc-700 bg-brutal_tint dark:bg-brutal_dark px-3 py-1.5 shadow-brutal_sm dark:shadow-[2px_2px_0px_0px_#000000]">
                            <span class="h-2 w-2 bg-emerald-500 border border-black"></span>
                            <span class="text-xs font-extrabold uppercase tracking-wide truncate max-w-[140px]">
                                {{ auth()->user()->name }}
                            </span>
                        </div>

                        <form method="POST" action="{{ route('logout') }}" class="hidden sm:inline-block">
                            @csrf
                            <button type="submit" class="btn-brutal-dark text-xs py-2 px-3">
                                Logout
                            </button>
                        </form>
                    @endauth

                    <button
                        type="button"
                        @click="mobile_open = !mobile_open"
                        aria-label="Buka menu navigasi"
                        class="lg:hidden inline-flex h-10 w-10 items-center justify-center border-2 border-black dark:border-zinc-700 bg-brutal_yellow text-black shadow-brutal_sm active:translate-x-[2px] active:translate-y-[2px] active:shadow-none transition-all"
                    >
                        <svg x-show="!mobile_open" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                        <svg x-show="mobile_open" x-cloak class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            {{-- Mobile Menu --}}
            <div x-show="mobile_open" x-cloak x-transition class="lg:hidden border-t-2 border-black dark:border-zinc-700 py-4 space-y-2">
                <a href="{{ $home_url }}" class="block px-3 py-2 text-xs font-extrabold uppercase tracking-wider border-2 border-transparent hover:border-black hover:bg-brutal_yellow hover:text-black">
                    Beranda
                </a>
                <a href="{{ $booking_create_url }}" class="block px-3 py-2 text-xs font-extrabold uppercase tracking-wider border-2 border-transparent hover:border-black hover:bg-brutal_yellow hover:text-black">
                    Booking Lapangan
                </a>
                <a href="{{ $booking_history_url }}" class="block px-3 py-2 text-xs font-extrabold uppercase tracking-wider border-2 border-transparent hover:border-black hover:bg-brutal_yellow hover:text-black">
                    Riwayat Booking
                </a>
                <a href="{{ $profile_url }}" class="block px-3 py-2 text-xs font-extrabold uppercase tracking-wider border-2 border-transparent hover:border-black hover:bg-brutal_yellow hover:text-black">
                    Profil Saya
                </a>
                @if (Route::has('otp.change_password.create'))
                    <a href="{{ route('otp.change_password.create') }}" class="block px-3 py-2 text-xs font-extrabold uppercase tracking-wider border-2 border-transparent hover:border-black hover:bg-brutal_yellow hover:text-black">
                        Ganti Sandi
                    </a>
                @endif

                @auth
                    <div class="pt-3 border-t-2 border-black dark:border-zinc-700 flex items-center justify-between gap-3">
                        <span class="text-xs font-extrabold uppercase">{{ auth()->user()->name }}</span>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="btn-brutal-dark text-xs py-1.5 px-3">
                                Logout
                            </button>
                        </form>
                    </div>
                @endauth
            </div>
        </div>
    </header>

    {{-- Optional Page Header --}}
    @if (isset($header) || View::hasSection('header'))
        <div class="border-b-2 border-black dark:border-zinc-700 bg-brutal_yellow text-black">
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 py-5">
                @isset($header)
                    {{ $header }}
                @else
                    @yield('header')
                @endisset
            </div>
        </div>
    @endif

    {{-- Main Content --}}
    <main class="flex-1 mx-auto w-full max-w-7xl px-4 sm:px-6 lg:px-8 py-8">
        @include('layouts.partials.flash_messages')

        @hasSection('content')
            @yield('content')
        @elseif (isset($slot) && ! is_array($slot))
            {{ $slot }}
        @endif
    </main>

    {{-- Footer Compact + Badge FIKK UNESA --}}
    <x-manor_footer :compact="true" />

    @stack('scripts')
</body>
</html>
