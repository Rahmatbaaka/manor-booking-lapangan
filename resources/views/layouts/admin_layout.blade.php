<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.partials.head_assets')
</head>
<body
    x-data="{ sidebar_open: false }"
    class="min-h-screen flex bg-brutal_cream text-black dark:bg-brutal_dark dark:text-white"
>
    @php
        $home_url = Route::has('home') ? route('home') : url('/');
        $admin_dashboard_url = Route::has('admin.dashboard') ? route('admin.dashboard') : url('/admin');
        $admin_bookings_url = Route::has('admin.bookings.index') ? route('admin.bookings.index') : '#';
        $admin_categories_url = Route::has('admin.sport_categories.index') ? route('admin.sport_categories.index') : '#';
        $admin_courts_url = Route::has('admin.courts.index') ? route('admin.courts.index') : '#';
        $admin_unavailabilities_url = Route::has('admin.unavailabilities.index') ? route('admin.unavailabilities.index') : '#';
        $admin_payments_url = Route::has('admin.payment_methods.index') ? route('admin.payment_methods.index') : '#';
        $admin_venue_url = Route::has('admin.venue_settings.edit') ? route('admin.venue_settings.edit') : '#';
    @endphp

    {{-- Overlay Mobile Sidebar --}}
    <div
        x-show="sidebar_open"
        x-cloak
        @click="sidebar_open = false"
        class="fixed inset-0 z-40 bg-black/60 lg:hidden"
    ></div>

    {{-- Sidebar Admin CMS --}}
    <aside
        :class="sidebar_open ? 'translate-x-0' : '-translate-x-full'"
        class="fixed inset-y-0 left-0 z-50 w-72 shrink-0 border-r-[3px] border-black dark:border-zinc-700 bg-white dark:bg-brutal_card_dark flex flex-col transition-transform duration-200 lg:static lg:translate-x-0"
    >
        {{-- Brand Logo Sidebar --}}
        <div class="h-20 px-5 border-b-[3px] border-black dark:border-zinc-700 flex items-center justify-between gap-3">
            <a href="{{ $admin_dashboard_url }}" class="flex items-center gap-3">
                <div class="bg-white border-2 border-black dark:border-zinc-700 p-1 shadow-brutal_sm dark:shadow-[2px_2px_0px_0px_#000000] shrink-0">
                    <img src="{{ asset('images/logos/logo_manor.webp') }}" alt="Logo Manor" class="h-9 w-9 object-contain">
                </div>
                <div>
                    <span class="block font-display text-lg font-black uppercase tracking-tight text-black dark:text-white leading-none">
                        MANOR
                    </span>
                    <span class="inline-block mt-1 bg-brutal_yellow text-black border border-black px-1.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider leading-none">
                        CMS ADMIN
                    </span>
                </div>
            </a>

            <button
                type="button"
                @click="sidebar_open = false"
                aria-label="Tutup sidebar"
                class="lg:hidden inline-flex h-9 w-9 items-center justify-center border-2 border-black dark:border-zinc-700 bg-brutal_cream dark:bg-brutal_dark"
            >
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                </svg>
            </button>
        </div>

        {{-- Menu Navigasi CMS --}}
        <nav class="flex-1 px-4 py-5 space-y-2 overflow-y-auto">
            <div class="px-2 pb-1 text-[11px] font-black uppercase tracking-widest text-zinc-500 dark:text-zinc-400">
                Manajemen Utama
            </div>

            <a
                href="{{ $admin_dashboard_url }}"
                class="flex items-center gap-3 px-3.5 py-2.5 text-xs font-extrabold uppercase tracking-wider border-2 transition-all {{ request()->routeIs('admin.dashboard') ? 'bg-brutal_yellow text-black border-black shadow-brutal_sm' : 'border-transparent hover:border-black dark:hover:border-zinc-500 hover:bg-brutal_tint dark:hover:bg-zinc-800' }}"
            >
                <span>Dashboard</span>
            </a>

            <a
                href="{{ $admin_bookings_url }}"
                class="flex items-center gap-3 px-3.5 py-2.5 text-xs font-extrabold uppercase tracking-wider border-2 transition-all {{ request()->routeIs('admin.bookings.*') ? 'bg-brutal_yellow text-black border-black shadow-brutal_sm' : 'border-transparent hover:border-black dark:hover:border-zinc-500 hover:bg-brutal_tint dark:hover:bg-zinc-800' }}"
            >
                <span>Kelola Booking</span>
            </a>

            <div class="pt-4 px-2 pb-1 text-[11px] font-black uppercase tracking-widest text-zinc-500 dark:text-zinc-400">
                Master Data CMS
            </div>

            <a
                href="{{ $admin_categories_url }}"
                class="flex items-center gap-3 px-3.5 py-2.5 text-xs font-extrabold uppercase tracking-wider border-2 transition-all {{ request()->routeIs('admin.sport_categories.*') ? 'bg-brutal_yellow text-black border-black shadow-brutal_sm' : 'border-transparent hover:border-black dark:hover:border-zinc-500 hover:bg-brutal_tint dark:hover:bg-zinc-800' }}"
            >
                <span>Kategori Lapangan</span>
            </a>

            <a
                href="{{ $admin_courts_url }}"
                class="flex items-center gap-3 px-3.5 py-2.5 text-xs font-extrabold uppercase tracking-wider border-2 transition-all {{ request()->routeIs('admin.courts.*') ? 'bg-brutal_yellow text-black border-black shadow-brutal_sm' : 'border-transparent hover:border-black dark:hover:border-zinc-500 hover:bg-brutal_tint dark:hover:bg-zinc-800' }}"
            >
                <span>Unit Lapangan</span>
            </a>

            <a
                href="{{ $admin_unavailabilities_url }}"
                class="flex items-center gap-3 px-3.5 py-2.5 text-xs font-extrabold uppercase tracking-wider border-2 transition-all {{ request()->routeIs('admin.unavailabilities.*') ? 'bg-brutal_yellow text-black border-black shadow-brutal_sm' : 'border-transparent hover:border-black dark:hover:border-zinc-500 hover:bg-brutal_tint dark:hover:bg-zinc-800' }}"
            >
                <span>Blokir Jadwal</span>
            </a>

            <a
                href="{{ $admin_payments_url }}"
                class="flex items-center gap-3 px-3.5 py-2.5 text-xs font-extrabold uppercase tracking-wider border-2 transition-all {{ request()->routeIs('admin.payment_methods.*') ? 'bg-brutal_yellow text-black border-black shadow-brutal_sm' : 'border-transparent hover:border-black dark:hover:border-zinc-500 hover:bg-brutal_tint dark:hover:bg-zinc-800' }}"
            >
                <span>Metode Pembayaran</span>
            </a>

            <a
                href="{{ $admin_venue_url }}"
                class="flex items-center gap-3 px-3.5 py-2.5 text-xs font-extrabold uppercase tracking-wider border-2 transition-all {{ request()->routeIs('admin.venue_settings.*') ? 'bg-brutal_yellow text-black border-black shadow-brutal_sm' : 'border-transparent hover:border-black dark:hover:border-zinc-500 hover:bg-brutal_tint dark:hover:bg-zinc-800' }}"
            >
                <span>Profil &amp; Lokasi Venue</span>
            </a>

            @if (Route::has('otp.change_password.create'))
                <a
                    href="{{ route('otp.change_password.create') }}"
                    class="flex items-center gap-3 px-3.5 py-2.5 text-xs font-extrabold uppercase tracking-wider border-2 transition-all {{ request()->routeIs('otp.change_password.*') ? 'bg-brutal_yellow text-black border-black shadow-brutal_sm' : 'border-transparent hover:border-black dark:hover:border-zinc-500 hover:bg-brutal_tint dark:hover:bg-zinc-800' }}"
                >
                    <span>Ganti Sandi</span>
                </a>
            @endif

            <div class="pt-4 border-t-2 border-black dark:border-zinc-700">
                <a
                    href="{{ $home_url }}"
                    class="flex items-center justify-between px-3.5 py-2.5 text-xs font-extrabold uppercase tracking-wider border-2 border-black dark:border-zinc-700 bg-brutal_cream dark:bg-brutal_dark hover:bg-brutal_yellow hover:text-black transition-all"
                >
                    <span>Lihat Halaman Publik</span>
                    <span>&rarr;</span>
                </a>
            </div>
        </nav>

        {{-- Info Akun Admin Sidebar --}}
        @auth
            <div class="p-4 border-t-2 border-black dark:border-zinc-700 bg-brutal_tint dark:bg-brutal_dark space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <div class="min-w-0">
                        <div class="text-xs font-black uppercase truncate text-black dark:text-white">
                            {{ auth()->user()->name }}
                        </div>
                        <div class="font-mono text-[11px] truncate text-zinc-700 dark:text-zinc-300">
                            {{ auth()->user()->email }}
                        </div>
                    </div>
                    <span class="bg-black text-brutal_yellow border border-black dark:border-zinc-700 px-2 py-0.5 text-[10px] font-black uppercase shrink-0">
                        ADMIN
                    </span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-brutal-dark text-xs w-full py-2">
                        Logout
                    </button>
                </form>
            </div>
        @endauth
    </aside>

    {{-- Area Konten Kanan --}}
    <div class="flex-1 flex flex-col min-w-0">
        {{-- Top Bar Admin --}}
        <header class="sticky top-0 z-30 h-20 border-b-[3px] border-black dark:border-zinc-700 bg-white dark:bg-brutal_card_dark px-4 sm:px-6 lg:px-8 flex items-center justify-between gap-4">
            <div class="flex items-center gap-3 min-w-0">
                <button
                    type="button"
                    @click="sidebar_open = true"
                    aria-label="Buka menu sidebar"
                    class="lg:hidden inline-flex h-10 w-10 items-center justify-center border-2 border-black dark:border-zinc-700 bg-brutal_yellow text-black shadow-brutal_sm active:translate-x-[2px] active:translate-y-[2px] active:shadow-none transition-all shrink-0"
                >
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2.5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                    </svg>
                </button>

                <h1 class="font-display text-lg sm:text-xl font-black uppercase tracking-tight truncate">
                    @yield('page_title', $page_title ?? 'Panel CMS Admin')
                </h1>
            </div>

            <div class="flex items-center gap-3 shrink-0">
                <x-theme_toggle />

                @if (Route::has('profile.edit'))
                    <a href="{{ route('profile.edit') }}" class="hidden sm:inline-flex btn-brutal-outline text-xs py-2 px-3">
                        Profil
                    </a>
                @endif
            </div>
        </header>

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
    </div>

    @stack('scripts')
</body>
</html>
