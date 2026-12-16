@props([
    'compact' => false,
    'venue_setting' => null,
])

@php
    $venue_name = $venue_setting->venue_name ?? 'Manor Booking Lapangan';
    $venue_address = $venue_setting->address ?? 'Kampus UNESA Lidah Wetan, Jl. Lidah Wetan, Kec. Lakarsantri, Surabaya, Jawa Timur 60213';
    $venue_maps_url = $venue_setting->google_maps_url ?? 'https://maps.google.com/?q=FIKK+UNESA+Lidah+Wetan+Surabaya';
    $venue_whatsapp = $venue_setting->contact_whatsapp ?? null;
    $open_time = isset($venue_setting->open_time) ? substr($venue_setting->open_time, 0, 5) : '08:00';
    $close_time = isset($venue_setting->close_time) ? substr($venue_setting->close_time, 0, 5) : '22:00';
@endphp

<footer id="lokasi-venue" class="mt-auto border-t-[3px] border-black dark:border-zinc-700 bg-white dark:bg-brutal_card_dark">
    <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8 {{ $compact ? 'py-5' : 'py-10' }}">
        @if (!$compact)
            <div class="grid grid-cols-1 gap-8 md:grid-cols-12 pb-8 border-b-2 border-black dark:border-zinc-700">
                <div class="md:col-span-5 space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="bg-white border-2 border-black dark:border-zinc-700 p-1 shadow-brutal_sm dark:shadow-[2px_2px_0px_0px_#000000] shrink-0">
                            <img src="{{ asset('images/logos/logo_manor.webp') }}" alt="Logo Manor" class="h-10 w-10 object-contain">
                        </div>
                        <div>
                            <div class="font-display text-xl font-black uppercase tracking-tight text-black dark:text-white leading-none">
                                MANOR
                            </div>
                            <span class="inline-block mt-1 bg-brutal_yellow text-black border border-black px-2 py-0.5 text-[11px] font-extrabold uppercase tracking-wider">
                                BOOKING LAPANGAN
                            </span>
                        </div>
                    </div>
                    <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300 leading-relaxed">
                        {{ $venue_setting->description ?? 'Sistem informasi dan reservasi lapangan olahraga resmi Manajemen Olahraga — Fakultas Ilmu Keolahragaan dan Kesehatan (FIKK), Universitas Negeri Surabaya.' }}
                    </p>
                </div>

                <div class="md:col-span-4 space-y-2.5">
                    <h3 class="text-xs font-black uppercase tracking-wider text-black dark:text-brutal_yellow">
                        Lokasi &amp; Jam Operasional
                    </h3>
                    <p class="text-sm font-medium text-zinc-800 dark:text-zinc-200 leading-relaxed">
                        {{ $venue_address }}
                    </p>
                    <p class="font-mono text-xs font-bold text-black dark:text-brutal_yellow">
                        Buka Setiap Hari: {{ $open_time }} – {{ $close_time }} WIB
                    </p>
                </div>

                <div class="md:col-span-3 flex flex-col items-start md:items-end justify-start gap-3">
                    <a
                        href="{{ $venue_maps_url }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn-brutal-yellow text-xs w-full md:w-auto"
                    >
                        Buka Google Maps
                    </a>

                    @if ($venue_whatsapp)
                        <a
                            href="https://wa.me/{{ preg_replace('/[^0-9]/', '', $venue_whatsapp) }}"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn-brutal-outline text-xs w-full md:w-auto"
                        >
                            Hubungi Admin (WA)
                        </a>
                    @endif
                </div>
            </div>
        @endif

        <div class="{{ $compact ? '' : 'pt-6' }} flex flex-col sm:flex-row items-start sm:items-center justify-between gap-4">
            <div class="text-xs font-bold uppercase tracking-wide text-zinc-700 dark:text-zinc-300">
                &copy; {{ date('Y') }} {{ $venue_name }}. All rights reserved.
            </div>

            {{-- Badge Selipan Pengelola: Manajemen Olahraga • FIKK UNESA --}}
            <div class="inline-flex flex-wrap items-center gap-3 border-2 border-black dark:border-zinc-700 bg-brutal_tint dark:bg-brutal_dark px-3 py-2 shadow-brutal_sm dark:shadow-[2px_2px_0px_0px_#000000]">
                <div class="flex items-center gap-1.5">
                    <div class="bg-black border-2 border-black dark:border-zinc-700 p-1">
                        <img src="{{ asset('images/logos/logo_fikk.webp') }}" alt="Logo FIKK UNESA" class="h-7 w-7 object-contain">
                    </div>
                    <div class="bg-black border-2 border-black dark:border-zinc-700 p-1">
                        <img src="{{ asset('images/logos/logo_unesa.webp') }}" alt="Logo UNESA" class="h-7 w-7 object-contain">
                    </div>
                </div>
                <div class="text-[11px] font-extrabold uppercase tracking-wider text-black dark:text-brutal_yellow leading-tight">
                    Dikelola oleh<br>
                    Manajemen Olahraga &bull; FIKK UNESA
                </div>
            </div>
        </div>
    </div>
</footer>
