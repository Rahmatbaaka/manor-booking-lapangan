<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Struk Pembayaran {{ $booking->invoice_code }}</title>
    <style>
        @page {
            margin: 24px;
        }
        body {
            font-family: DejaVu Sans, Arial, sans-serif;
            font-size: 12px;
            color: #000000;
            margin: 0;
            padding: 0;
        }
        .receipt-box {
            border: 3px solid #000000;
            background-color: #FFFFFF;
        }
        .header-band {
            background-color: #FACC15;
            border-bottom: 3px solid #000000;
            padding: 16px 20px;
        }
        .header-table {
            width: 100%;
            border-collapse: collapse;
        }
        .logo-box {
            display: inline-block;
            background-color: #FFFFFF;
            border: 2px solid #000000;
            padding: 4px;
        }
        .brand-title {
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin: 0;
        }
        .brand-subtitle {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            margin-top: 3px;
        }
        .status-stamp {
            display: inline-block;
            background-color: #86EFAC;
            color: #000000;
            border: 2px solid #000000;
            padding: 6px 12px;
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .section {
            padding: 16px 20px;
            border-bottom: 2px solid #000000;
        }
        .section-title {
            font-size: 10px;
            font-weight: bold;
            text-transform: uppercase;
            letter-spacing: 1px;
            background-color: #000000;
            color: #FACC15;
            display: inline-block;
            padding: 3px 8px;
            margin-bottom: 10px;
        }
        .info-table {
            width: 100%;
            border-collapse: collapse;
        }
        .info-table td {
            padding: 5px 4px;
            vertical-align: top;
        }
        .label-col {
            width: 34%;
            font-weight: bold;
            color: #333333;
        }
        .value-col {
            width: 66%;
            font-weight: bold;
        }
        .total-box {
            background-color: #FEF9C3;
            border: 2px solid #000000;
            padding: 12px 16px;
            margin-top: 10px;
        }
        .total-table {
            width: 100%;
            border-collapse: collapse;
        }
        .total-label {
            font-size: 12px;
            font-weight: bold;
            text-transform: uppercase;
        }
        .total-amount {
            font-size: 18px;
            font-weight: bold;
            text-align: right;
        }
        .footer-band {
            padding: 14px 20px;
            background-color: #FFFDF5;
        }
        .badge-logo-dark {
            display: inline-block;
            background-color: #000000;
            border: 2px solid #000000;
            padding: 3px;
            margin-right: 4px;
            vertical-align: middle;
        }
    </style>
</head>
<body>
    @php
        $venue_name = $venue_setting->venue_name ?? 'Manor Booking Lapangan';
        $venue_address = $venue_setting->address ?? 'Kampus UNESA Lidah Wetan, Surabaya';
        $logo_manor_path = public_path('images/logos/logo_manor.webp');
        $logo_fikk_path = public_path('images/logos/logo_fikk.webp');
        $logo_unesa_path = public_path('images/logos/logo_unesa.webp');
    @endphp

    <div class="receipt-box">
        {{-- Header Kuning --}}
        <div class="header-band">
            <table class="header-table">
                <tr>
                    <td style="width: 62px; vertical-align: middle;">
                        @if (file_exists($logo_manor_path))
                            <div class="logo-box">
                                <img src="{{ $logo_manor_path }}" alt="Logo Manor" style="width: 44px; height: 44px;">
                            </div>
                        @endif
                    </td>
                    <td style="vertical-align: middle; padding-left: 10px;">
                        <div class="brand-title">{{ $venue_name }}</div>
                        <div class="brand-subtitle">Manajemen Olahraga &bull; Universitas Negeri Surabaya</div>
                        <div style="font-size: 10px; margin-top: 2px;">{{ $venue_address }}</div>
                    </td>
                    <td style="text-align: right; vertical-align: middle;">
                        <div class="status-stamp">LUNAS / APPROVED</div>
                        <div style="font-size: 11px; font-weight: bold; margin-top: 6px;">
                            {{ $booking->invoice_code }}
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        {{-- Rincian Penyewa & Verifikasi --}}
        <div class="section">
            <div class="section-title">Bukti Pembayaran Resmi</div>
            <table class="info-table">
                <tr>
                    <td class="label-col">Nomor Invoice</td>
                    <td class="value-col">{{ $booking->invoice_code }}</td>
                </tr>
                <tr>
                    <td class="label-col">Nama Penyewa</td>
                    <td class="value-col">{{ $booking->user?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label-col">Email / WhatsApp</td>
                    <td class="value-col">
                        {{ $booking->user?->email ?? '-' }}
                        @if ($booking->user?->phone_number)
                            / {{ $booking->user->phone_number }}
                        @endif
                    </td>
                </tr>
                <tr>
                    <td class="label-col">Waktu Verifikasi Admin</td>
                    <td class="value-col">
                        {{ $booking->verified_at ? $booking->verified_at->format('d/m/Y H:i').' WIB' : '-' }}
                        @if ($booking->verifier)
                            (oleh {{ $booking->verifier->name }})
                        @endif
                    </td>
                </tr>
            </table>
        </div>

        {{-- Rincian Lapangan & Jadwal --}}
        <div class="section">
            <div class="section-title">Detail Reservasi Lapangan</div>
            <table class="info-table">
                <tr>
                    <td class="label-col">Kategori Olahraga</td>
                    <td class="value-col">{{ $booking->court?->sport_category?->name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label-col">Unit Lapangan</td>
                    <td class="value-col">{{ $booking->court?->court_name ?? '-' }}</td>
                </tr>
                <tr>
                    <td class="label-col">Lokasi Venue</td>
                    <td class="value-col">{{ $venue_name }} — {{ $venue_address }}</td>
                </tr>
                <tr>
                    <td class="label-col">Tanggal Main</td>
                    <td class="value-col">{{ $booking->booking_date?->format('d F Y') }}</td>
                </tr>
                <tr>
                    <td class="label-col">Rentang Jam Main</td>
                    <td class="value-col">
                        {{ substr($booking->start_time, 0, 5) }} – {{ substr($booking->end_time, 0, 5) }} WIB
                        ({{ $booking->duration_hours }} Jam)
                    </td>
                </tr>
                <tr>
                    <td class="label-col">Metode Pembayaran</td>
                    <td class="value-col">
                        {{ $booking->payment_method?->provider_name ?? '-' }}
                        @if ($booking->payment_method?->account_number)
                            ({{ $booking->payment_method->account_number }})
                        @endif
                    </td>
                </tr>
                @if ($booking->admin_note)
                    <tr>
                        <td class="label-col">Catatan Admin</td>
                        <td class="value-col">{{ $booking->admin_note }}</td>
                    </tr>
                @endif
            </table>

            <div class="total-box">
                <table class="total-table">
                    @if (isset($price_breakdown))
                        @if ($price_breakdown['day_hours'] > 0)
                            <tr>
                                <td style="font-size: 11px; padding-bottom: 4px;">Jam Siang ({{ $price_breakdown['day_hours'] }} jam &times; Rp 75.000)</td>
                                <td style="font-size: 11px; text-align: right; padding-bottom: 4px;">Rp {{ number_format($price_breakdown['day_subtotal'], 0, ',', '.') }}</td>
                            </tr>
                        @endif
                        @if ($price_breakdown['night_hours'] > 0)
                            <tr>
                                <td style="font-size: 11px; padding-bottom: 4px;">Jam Malam ({{ $price_breakdown['night_hours'] }} jam &times; Rp 100.000)</td>
                                <td style="font-size: 11px; text-align: right; padding-bottom: 4px;">Rp {{ number_format($price_breakdown['night_subtotal'], 0, ',', '.') }}</td>
                            </tr>
                        @endif
                    @endif
                    <tr>
                        <td class="total-label" style="border-top: 1px solid #000000; padding-top: 6px;">Total Pembayaran</td>
                        <td class="total-amount" style="border-top: 1px solid #000000; padding-top: 6px;">
                            Rp {{ number_format($booking->total_price, 0, ',', '.') }}
                        </td>
                    </tr>
                </table>
            </div>
        </div>

        {{-- Footer Co-Branding FIKK UNESA --}}
        <div class="footer-band">
            <table style="width: 100%; border-collapse: collapse;">
                <tr>
                    <td style="vertical-align: middle;">
                        @if (file_exists($logo_fikk_path))
                            <span class="badge-logo-dark">
                                <img src="{{ $logo_fikk_path }}" alt="Logo FIKK" style="width: 24px; height: 24px;">
                            </span>
                        @endif
                        @if (file_exists($logo_unesa_path))
                            <span class="badge-logo-dark">
                                <img src="{{ $logo_unesa_path }}" alt="Logo UNESA" style="width: 24px; height: 24px;">
                            </span>
                        @endif
                        <span style="font-size: 10px; font-weight: bold; text-transform: uppercase; vertical-align: middle;">
                            Dikelola oleh Manajemen Olahraga &bull; FIKK — Universitas Negeri Surabaya
                        </span>
                    </td>
                    <td style="text-align: right; font-size: 9px; color: #555555; vertical-align: middle;">
                        Struk sah diterbitkan secara digital.<br>
                        Harap tunjukkan struk ini kepada petugas arena saat tiba.
                    </td>
                </tr>
            </table>
        </div>
    </div>
</body>
</html>
