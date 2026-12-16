<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Services\OtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class OtpPasswordResetController extends Controller
{
    /**
     * Create a new controller instance.
     */
    public function __construct(private readonly OtpService $otp_service) {}

    /**
     * Display the 2-step OTP forgot password page.
     */
    public function create(Request $request): View
    {
        $reset_email = old('email', (string) $request->session()->get('otp_reset_email', ''));

        return view('auth.forgot_password_otp', compact('reset_email'));
    }

    /**
     * Generate and send a 6-digit OTP code to the user's email.
     */
    public function send_otp(Request $request): RedirectResponse
    {
        $validated_data = $request->validate([
            'email' => ['required', 'string', 'email', 'exists:users,email'],
        ], [
            'email.exists' => 'Email tersebut tidak terdaftar pada sistem.',
        ]);

        $email = strtolower(trim($validated_data['email']));

        $this->otp_service->generate_and_send($email, 'forgot_password');

        $request->session()->put('otp_reset_email', $email);

        return redirect()
            ->route('otp.forgot_password.create')
            ->with('status', "Kode OTP 6-digit telah dikirim ke {$email}. Berlaku selama 10 menit.");
    }

    /**
     * Verify the 6-digit OTP code and update the user's password.
     */
    public function reset_password(Request $request): RedirectResponse
    {
        $validated_data = $request->validate([
            'email' => ['required', 'string', 'email', 'exists:users,email'],
            'otp_code' => ['required', 'digits:6'],
            'password' => ['required', 'confirmed', Rules\Password::defaults()],
        ]);

        $email = strtolower(trim($validated_data['email']));

        $is_valid = $this->otp_service->verify_and_consume(
            $email,
            'forgot_password',
            $validated_data['otp_code']
        );

        if (! $is_valid) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['otp_code' => 'Kode OTP tidak valid atau sudah kadaluwarsa.']);
        }

        $user = User::where('email', $email)->firstOrFail();
        $user->update([
            'password' => Hash::make($validated_data['password']),
        ]);

        $request->session()->forget('otp_reset_email');

        return redirect()
            ->route('login')
            ->with('status', 'Sandi Anda berhasil direset. Silakan login menggunakan sandi baru.');
    }
}
