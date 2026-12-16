<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.partials.head_assets')
</head>
<body class="min-h-screen flex flex-col bg-brutal_cream text-black dark:bg-brutal_dark dark:text-white">
    @php
        $home_url = Route::has('home') ? route('home') : url('/');
    @endphp

    {{-- Top Navbar Publik (Sticky) --}}
    <header
        x-data="{ mobile_open: false }"
        class="sticky top-0 z-40 border-b-[3px] border-black dark:border-zinc-700 bg-brutal_cream/95 dark:bg-brutal_dark/95 backdrop-blur"
    >
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-20 items-center justify-between gap-4">
                {{-- Brand Logo Kiri --}}
                <a href="{{ $home_url }}" class="flex items-center gap-3 shrink-0 group">
                    <div class="bg-white border-2 border-black dark:border-zinc-700 p-1 shadow-brutal_sm dark:shadow-[2px_2px_0px_0px_#000000] transition-transform group-hover:-translate-y-0.5">
                        <img src="{{ asset('images/logos/logo_manor.webp') }}" alt="Logo Manor" class="h-10 w-10 object-contain">
                    </div>
                    <div>
                        <span class="block font-display text-xl font-black uppercase tracking-tight text-black dark:text-white leading-none">
                            MANOR
                        </span>
                        <span class="inline-block mt-1 bg-brutal_yellow text-black border border-black px-1.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider leading-none">
                            BOOKING LAPANGAN
                        </span>
                    </div>
                </a>

                {{-- Navigasi Tengah (Desktop) --}}
                <nav class="hidden lg:flex items-center gap-1">
                    <a href="{{ $home_url }}#beranda" class="px-3 py-2 text-sm font-extrabold uppercase tracking-wide text-black dark:text-white hover:bg-brutal_yellow hover:text-black border-2 border-transparent hover:border-black transition-all">
                        Beranda
                    </a>
                    <a href="{{ $home_url }}#daftar-lapangan" class="px-3 py-2 text-sm font-extrabold uppercase tracking-wide text-black dark:text-white hover:bg-brutal_yellow hover:text-black border-2 border-transparent hover:border-black transition-all">
                        Daftar Lapangan
                    </a>
                    <a href="{{ $home_url }}#cek-jadwal" class="px-3 py-2 text-sm font-extrabold uppercase tracking-wide text-black dark:text-white hover:bg-brutal_yellow hover:text-black border-2 border-transparent hover:border-black transition-all">
                        Cek Jadwal
                    </a>
                    <a href="{{ $home_url }}#lokasi-venue" class="px-3 py-2 text-sm font-extrabold uppercase tracking-wide text-black dark:text-white hover:bg-brutal_yellow hover:text-black border-2 border-transparent hover:border-black transition-all">
                        Lokasi Venue
                    </a>
                </nav>

                {{-- Aksi Kanan (Theme Toggle & Auth) --}}
                <div class="flex items-center gap-2.5">
                    <x-theme_toggle />

                    @auth
                        @if (auth()->user()->is_admin())
                            <a
                                href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : route('dashboard') }}"
                                class="hidden sm:inline-flex btn-brutal-yellow text-xs py-2 px-4"
                            >
                                Panel Admin
                            </a>
                        @else
                            <a
                                href="{{ Route::has('user.bookings.index') ? route('user.bookings.index') : route('dashboard') }}"
                                class="hidden sm:inline-flex btn-brutal-yellow text-xs py-2 px-4"
                            >
                                Booking Saya
                            </a>
                        @endif

                        <form method="POST" action="{{ route('logout') }}" class="hidden sm:inline-block">
                            @csrf
                            <button type="submit" class="btn-brutal-outline text-xs py-2 px-3">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="hidden sm:inline-flex btn-brutal-outline text-xs py-2 px-4">
                            Login
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="hidden sm:inline-flex btn-brutal-yellow text-xs py-2 px-4">
                                Register
                            </a>
                        @endif
                    @endauth

                    {{-- Hamburger Button (Mobile) --}}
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

            {{-- Mobile Menu Drawer --}}
            <div
                x-show="mobile_open"
                x-cloak
                x-transition
                class="lg:hidden border-t-2 border-black dark:border-zinc-700 py-4 space-y-2"
            >
                <a href="{{ $home_url }}#beranda" @click="mobile_open = false" class="block px-3 py-2 text-sm font-extrabold uppercase border-2 border-transparent hover:border-black hover:bg-brutal_yellow hover:text-black">
                    Beranda
                </a>
                <a href="{{ $home_url }}#daftar-lapangan" @click="mobile_open = false" class="block px-3 py-2 text-sm font-extrabold uppercase border-2 border-transparent hover:border-black hover:bg-brutal_yellow hover:text-black">
                    Daftar Lapangan
                </a>
                <a href="{{ $home_url }}#cek-jadwal" @click="mobile_open = false" class="block px-3 py-2 text-sm font-extrabold uppercase border-2 border-transparent hover:border-black hover:bg-brutal_yellow hover:text-black">
                    Cek Jadwal
                </a>
                <a href="{{ $home_url }}#lokasi-venue" @click="mobile_open = false" class="block px-3 py-2 text-sm font-extrabold uppercase border-2 border-transparent hover:border-black hover:bg-brutal_yellow hover:text-black">
                    Lokasi Venue
                </a>

                <div class="pt-3 border-t-2 border-black dark:border-zinc-700 flex flex-wrap gap-2">
                    @auth
                        @if (auth()->user()->is_admin())
                            <a href="{{ Route::has('admin.dashboard') ? route('admin.dashboard') : route('dashboard') }}" class="btn-brutal-yellow text-xs flex-1">
                                Panel Admin
                            </a>
                        @else
                            <a href="{{ Route::has('user.bookings.index') ? route('user.bookings.index') : route('dashboard') }}" class="btn-brutal-yellow text-xs flex-1">
                                Booking Saya
                            </a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="flex-1">
                            @csrf
                            <button type="submit" class="btn-brutal-outline text-xs w-full">
                                Logout
                            </button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="btn-brutal-outline text-xs flex-1">
                            Login
                        </a>
                        @if (Route::has('register'))
                            <a href="{{ route('register') }}" class="btn-brutal-yellow text-xs flex-1">
                                Register
                            </a>
                        @endif
                    @endauth
                </div>
            </div>
        </div>
    </header>

    {{-- Konten Utama --}}
    <main class="flex-1">
        @if (session('success') || session('error') || session('status'))
            <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 pt-6">
                @include('layouts.partials.flash_messages')
            </div>
        @endif

        @hasSection('content')
            @yield('content')
        @elseif (isset($slot) && ! is_array($slot))
            {{ $slot }}
        @endif
    </main>

    {{-- Footer Publik + Badge FIKK UNESA --}}
    <x-manor_footer :venue_setting="$venue_setting ?? null" />

    @stack('scripts')
</body>
</html>
