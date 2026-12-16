@extends('layouts.user_layout')

@section('title', 'Dashboard Penyewa — Manor Booking Lapangan')

@section('header')
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <div>
            <span class="inline-block bg-black text-brutal_yellow px-2 py-0.5 text-[11px] font-black uppercase tracking-wider">
                AREA PENYEWA
            </span>
            <h1 class="mt-1 font-display text-2xl font-black uppercase tracking-tight">
                Selamat Datang, {{ auth()->user()->name }}
            </h1>
        </div>
        <a href="{{ Route::has('home') ? route('home') : url('/') }}" class="btn-brutal-dark text-xs">
            Lihat Jadwal &amp; Lapangan
        </a>
    </div>
@endsection

@section('content')
    <div class="card-brutal p-6 space-y-4">
        <p class="font-bold text-base">
            {{ __("You're logged in!") }}
        </p>
        <p class="text-sm font-medium text-zinc-700 dark:text-zinc-300">
            Silakan buat reservasi lapangan baru, pantau status verifikasi pembayaran, atau unduh struk pembayaran PDF Anda.
        </p>
        <div class="flex flex-wrap items-center gap-3 pt-2">
            <a href="{{ route('user.bookings.create') }}" class="btn-brutal-yellow text-xs">
                + Buat Booking Baru
            </a>
            <a href="{{ route('user.bookings.index') }}" class="btn-brutal-outline text-xs">
                Riwayat Booking Saya
            </a>
        </div>
    </div>
@endsection
