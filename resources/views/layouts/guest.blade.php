<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    @include('layouts.partials.head_assets')
</head>
<body class="min-h-screen flex flex-col bg-brutal_cream text-black dark:bg-brutal_dark dark:text-white">
    @php
        $home_url = Route::has('home') ? route('home') : url('/');
    @endphp

    {{-- Top Bar Guest --}}
    <header class="border-b-[3px] border-black dark:border-zinc-700 bg-brutal_cream dark:bg-brutal_dark">
        <div class="mx-auto max-w-6xl px-4 sm:px-6 lg:px-8">
            <div class="flex h-20 items-center justify-between gap-4">
                <a href="{{ $home_url }}" class="flex items-center gap-3 group">
                    <div class="bg-white border-2 border-black dark:border-zinc-600 p-1 shadow-brutal_sm transition-transform group-hover:-translate-y-0.5">
                        <img src="{{ asset('images/logos/logo_manor.webp') }}" alt="Logo Manor" class="h-10 w-10 object-contain">
                    </div>
                    <div>
                        <span class="block font-display text-xl font-black uppercase tracking-tight leading-none">
                            MANOR
                        </span>
                        <span class="inline-block mt-1 bg-brutal_yellow text-black border border-black px-1.5 py-0.5 text-[10px] font-extrabold uppercase tracking-wider leading-none">
                            BOOKING LAPANGAN
                        </span>
                    </div>
                </a>

                <div class="flex items-center gap-2.5">
                    <a href="{{ $home_url }}" class="hidden sm:inline-flex btn-brutal-outline text-xs py-2 px-3">
                        &larr; Beranda
                    </a>
                    <x-theme_toggle />
                </div>
            </div>
        </div>
    </header>

    {{-- Konten Auth: Split Panel --}}
    <main class="flex-1 flex items-center">
        <div class="mx-auto w-full max-w-6xl px-4 sm:px-6 lg:px-8 py-10 sm:py-14">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                {{-- Panel Branding Kuning --}}
                <div class="hidden lg:flex lg:col-span-6 bg-brutal_yellow text-black border-2 border-black shadow-brutal dark:shadow-[4px_4px_0px_0px_#000000] p-10 flex-col justify-between gap-8">
                    <div class="space-y-5">
                        <span class="inline-block bg-black text-brutal_yellow px-3 py-1 text-xs font-black uppercase tracking-widest">
                            AREA PENYEWA &amp; PENGELOLA
                        </span>
                        <h1 class="font-display text-4xl font-black uppercase tracking-tight leading-[1.08]">
                            Sewa Lapangan Jadi Lebih Cepat &amp; Transparan
                        </h1>
                        <ul class="space-y-2.5 text-sm font-bold">
                            <li class="flex items-start gap-2.5">
                                <span class="bg-black text-white px-1.5 text-xs font-black">01</span>
                                Cek slot jadwal kosong secara real-time.
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="bg-black text-white px-1.5 text-xs font-black">02</span>
                                Bayar via Transfer Bank, GoPay, atau ShopeePay.
                            </li>
                            <li class="flex items-start gap-2.5">
                                <span class="bg-black text-white px-1.5 text-xs font-black">03</span>
                                Unduh struk PDF resmi setelah diverifikasi Admin.
                            </li>
                        </ul>
                    </div>

                    <div class="bg-white border-2 border-black p-4 flex items-center gap-4 shadow-brutal_sm">
                        <div class="flex items-center gap-2 shrink-0">
                            <div class="bg-black border-2 border-black p-1">
                                <img src="{{ asset('images/logos/logo_fikk.webp') }}" alt="Logo FIKK UNESA" class="h-10 w-10 object-contain">
                            </div>
                            <div class="bg-black border-2 border-black p-1">
                                <img src="{{ asset('images/logos/logo_unesa.webp') }}" alt="Logo UNESA" class="h-10 w-10 object-contain">
                            </div>
                        </div>
                        <div>
                            <div class="text-[10px] font-black uppercase tracking-widest text-manor_teal">
                                PENGELOLA RESMI
                            </div>
                            <div class="text-sm font-black uppercase leading-snug">
                                Dikelola oleh Manajemen Olahraga &bull; FIKK UNESA
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kartu Form --}}
                <div class="lg:col-span-6 flex">
                    <div class="card-brutal w-full p-6 sm:p-8 lg:p-10">
                        {{ $slot }}

                        {{-- Badge FIKK UNESA (mobile) --}}
                        <div class="lg:hidden mt-8 pt-5 border-t-2 border-black dark:border-zinc-700 flex items-center gap-3">
                            <div class="bg-black border-2 border-black dark:border-zinc-600 p-1">
                                <img src="{{ asset('images/logos/logo_fikk.webp') }}" alt="Logo FIKK UNESA" class="h-7 w-7 object-contain">
                            </div>
                            <div class="bg-black border-2 border-black dark:border-zinc-600 p-1">
                                <img src="{{ asset('images/logos/logo_unesa.webp') }}" alt="Logo UNESA" class="h-7 w-7 object-contain">
                            </div>
                            <span class="text-[11px] font-extrabold uppercase tracking-wider leading-tight">
                                Dikelola oleh Manajemen Olahraga &bull; FIKK UNESA
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </main>

    <x-manor_footer :compact="true" />
</body>
</html>
