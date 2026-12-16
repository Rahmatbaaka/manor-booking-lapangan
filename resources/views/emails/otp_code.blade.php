<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kode OTP — Manor Booking Lapangan</title>
</head>
<body style="font-family: Arial, sans-serif; background-color: #FFFDF5; color: #000000; padding: 24px; margin: 0;">
    <div style="max-width: 520px; margin: 0 auto; background-color: #FFFFFF; border: 3px solid #000000;">
        <div style="background-color: #FACC15; border-bottom: 3px solid #000000; padding: 18px 24px;">
            <div style="font-size: 18px; font-weight: bold; text-transform: uppercase; letter-spacing: 0.5px;">
                MANOR BOOKING LAPANGAN
            </div>
            <div style="font-size: 11px; font-weight: bold; text-transform: uppercase; margin-top: 4px;">
                Manajemen Olahraga &bull; FIKK UNESA
            </div>
        </div>

        <div style="padding: 24px;">
            <p style="font-size: 14px; font-weight: bold; margin-top: 0;">
                {{ $purpose === 'forgot_password' ? 'Permintaan Reset Sandi Akun' : 'Permintaan Ganti Sandi Akun' }}
            </p>
            <p style="font-size: 13px; line-height: 1.6;">
                Gunakan 6-digit kode OTP di bawah ini untuk melanjutkan proses pembaruan sandi Anda:
            </p>

            <div style="margin: 20px 0; padding: 16px; background-color: #FEF9C3; border: 2px solid #000000; text-align: center;">
                <span style="font-family: monospace; font-size: 32px; font-weight: bold; letter-spacing: 8px; color: #000000;">
                    {{ $otp_code }}
                </span>
            </div>

            <p style="font-size: 12px; font-weight: bold; color: #333333;">
                Kode OTP ini berlaku selama {{ $expires_in_minutes }} menit dan hanya dapat digunakan satu kali.
            </p>
            <p style="font-size: 12px; color: #555555; margin-bottom: 0;">
                Jika Anda tidak merasa meminta kode ini, abaikan email ini dan jangan bagikan kode OTP kepada siapa pun.
            </p>
        </div>
    </div>
</body>
</html>
