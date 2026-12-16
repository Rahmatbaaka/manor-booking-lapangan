<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<meta name="csrf-token" content="{{ csrf_token() }}">

<title>@yield('title', $title ?? config('app.name', 'Manor Booking Lapangan'))</title>

<link rel="icon" type="image/webp" href="{{ asset('images/logos/logo_manor.webp') }}">

{{-- Google Fonts: Plus Jakarta Sans, Space Grotesk & JetBrains Mono --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=JetBrains+Mono:wght@500;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Space+Grotesk:wght@600;700&display=swap" rel="stylesheet">

{{-- Inisialisasi tema sebelum render: default Light Mode, Dark Mode hanya jika dipilih user --}}
<script>
    (function () {
        if (localStorage.getItem('theme') === 'dark') {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    })();
</script>

<style>
    [x-cloak] {
        display: none !important;
    }
</style>

@vite(['resources/css/app.css', 'resources/js/app.js'])
