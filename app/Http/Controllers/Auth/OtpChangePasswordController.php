<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Services\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class OtpChangePasswordController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(private readonly OtpService $otp_service) {}

    /**
     * Display the OTP-verified change password page for the logged-in user or admin.
     */
    public function create(Request $request): View
    {
        $user = $request->user();
        $layout = $user->is_admin() ? 'layouts.admin_layout' : 'layouts.user_layout';

        return view('auth.change_password_otp', compact('user', 'layout'));
    }

    /**
     * Send a 6-digit OTP code to the authenticated user's email address.
     */
    public function send_otp(Request $request): RedirectResponse
    {
        $user = $request->user();

        $this->otp_service->generate_and_send($user->email, 'change_password');

        return redirect()
            ->route('otp.change_password.create')
            ->with('status', "Kode OTP 6-digit telah dikirim ke {$user->email}. Berlaku selama 10 menit.");
    }

    /**
     * Verify the 6-digit OTP code and update the authenticated user's password.
     */
    public function update_password(Request $request): RedirectResponse
    {
        $validated_data = $request->validate([
            'otp_code' => ['required', 'digits:6'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $user = $request->user();

        $is_valid = $this->otp_service->verify_and_consume(
            $user->email,
            'change_password',
            $validated_data['otp_code']
        );

        if (! $is_valid) {
            return back()->withErrors([
                'otp_code' => 'Kode OTP tidak valid atau sudah kadaluwarsa.',
            ]);
        }

        $user->update([
            'password' => Hash::make($validated_data['password']),
        ]);

        return redirect()
            ->route('otp.change_password.create')
            ->with('success', 'Kata sandi akun Anda berhasil diperbarui.');
    }
}
