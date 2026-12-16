@extends('layouts.admin_layout')

@section('title', 'Tambah Metode Pembayaran — CMS Admin')
@section('page_title', 'Tambah Metode Pembayaran')

@section('content')
    <div class="max-w-2xl">
        <div class="card-brutal p-6 sm:p-8 space-y-6">
            <form method="POST" action="{{ route('admin.payment_methods.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="provider_name" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                        Nama Provider / Bank *
                    </label>
                    <input
                        id="provider_name"
                        type="text"
                        name="provider_name"
                        value="{{ old('provider_name') }}"
                        placeholder="Contoh: Transfer Bank BRI, GoPay, ShopeePay"
                        required
                        class="input-brutal"
                    >
                    @error('provider_name')
                        <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="account_number" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                        Nomor Rekening / Nomor E-Wallet *
                    </label>
                    <input
                        id="account_number"
                        type="text"
                        name="account_number"
                        value="{{ old('account_number') }}"
                        placeholder="Contoh: 880012345678"
                        required
                        class="input-brutal font-mono"
                    >
                    @error('account_number')
                        <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="account_holder_name" class="block text-xs font-black uppercase tracking-wider mb-1.5">
                        Nama Pemilik Rekening / Akun *
                    </label>
                    <input
                        id="account_holder_name"
                        type="text"
                        name="account_holder_name"
                        value="{{ old('account_holder_name') }}"
                        placeholder="Contoh: Manor Booking Lapangan"
                        required
                        class="input-brutal"
                    >
                    @error('account_holder_name')
                        <p class="mt-1.5 text-xs font-bold text-red-600 dark:text-red-400">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex items-center gap-3">
                    <input
                        id="is_active"
                        type="checkbox"
                        name="is_active"
                        value="1"
                        {{ old('is_active', true) ? 'checked' : '' }}
                        class="h-5 w-5 border-2 border-black text-brutal_yellow focus:ring-0"
                    >
                    <label for="is_active" class="text-xs font-black uppercase tracking-wider">
                        Aktifkan metode pembayaran untuk penyewa
                    </label>
                </div>

                <div class="pt-3 flex items-center gap-3">
                    <button type="submit" class="btn-brutal-yellow text-xs">
                        Simpan Metode
                    </button>
                    <a href="{{ route('admin.payment_methods.index') }}" class="btn-brutal-outline text-xs">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </div>
@endsection
