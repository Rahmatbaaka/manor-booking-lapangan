<?php

namespace App\Services;

use App\Mail\SendOtpMail;
use App\Models\OtpCode;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class OtpService
{
    public const EXPIRY_MINUTES = 10;

    /**
     * Generate a 6-digit OTP code, store its hash, and email it to the user.
     */
    public function generate_and_send(string $email, string $purpose): OtpCode
    {
        $normalized_email = strtolower(trim($email));
        $plain_otp = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $otp_record = DB::transaction(function () use ($normalized_email, $purpose, $plain_otp): OtpCode {
            OtpCode::where('email', $normalized_email)
                ->where('purpose', $purpose)
                ->whereNull('used_at')
                ->update(['used_at' => now()]);

            return OtpCode::create([
                'email' => $normalized_email,
                'purpose' => $purpose,
                'otp_hash' => Hash::make($plain_otp),
                'expires_at' => now()->addMinutes(self::EXPIRY_MINUTES),
            ]);
        });

        Mail::to($normalized_email)->send(new SendOtpMail(
            otp_code: $plain_otp,
            purpose: $purpose,
            expires_in_minutes: self::EXPIRY_MINUTES
        ));

        return $otp_record;
    }

    /**
     * Validate a 6-digit OTP code against the latest unused record and mark it as used.
     */
    public function verify_and_consume(string $email, string $purpose, string $otp_code): bool
    {
        $normalized_email = strtolower(trim($email));

        return DB::transaction(function () use ($normalized_email, $purpose, $otp_code): bool {
            $otp_record = OtpCode::where('email', $normalized_email)
                ->where('purpose', $purpose)
                ->whereNull('used_at')
                ->latest('id')
                ->lockForUpdate()
                ->first();

            if (! $otp_record || $otp_record->is_expired()) {
                return false;
            }

            if (! Hash::check($otp_code, $otp_record->otp_hash)) {
                return false;
            }

            $otp_record->update(['used_at' => now()]);

            return true;
        });
    }
}
