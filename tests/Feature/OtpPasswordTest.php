<?php

namespace Tests\Feature;

use App\Mail\SendOtpMail;
use App\Models\OtpCode;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class OtpPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_links_to_otp_forgot_password_page(): void
    {
        $this->get(route('login'))
            ->assertOk()
            ->assertSee(route('otp.forgot_password.create'));

        $this->get(route('otp.forgot_password.create'))
            ->assertOk()
            ->assertSee('Lupa Kata Sandi')
            ->assertSee('Kirim OTP');
    }

    public function test_forgot_password_otp_flow_resets_password_and_prevents_reuse_or_expiry(): void
    {
        Mail::fake();

        $user = User::factory()->create([
            'email' => 'penyewa@manor.test',
            'role' => 'user',
        ]);

        // Step 1: Send OTP
        $this->post(route('otp.forgot_password.send'), [
            'email' => $user->email,
        ])->assertRedirect(route('otp.forgot_password.create'));

        $captured_otp = null;

        Mail::assertSent(SendOtpMail::class, function (SendOtpMail $mail) use ($user, &$captured_otp): bool {
            $captured_otp = $mail->otp_code;

            return $mail->hasTo($user->email)
                && $mail->purpose === 'forgot_password'
                && preg_match('/^\d{6}$/', $mail->otp_code) === 1;
        });

        $otp_record = OtpCode::where('email', $user->email)->firstOrFail();
        $this->assertNotSame($captured_otp, $otp_record->otp_hash);
        $this->assertTrue(Hash::check($captured_otp, $otp_record->otp_hash));
        $this->assertNull($otp_record->used_at);

        // Wrong OTP fails
        $this->post(route('otp.forgot_password.reset'), [
            'email' => $user->email,
            'otp_code' => '999999',
            'password' => 'new-secret-123',
            'password_confirmation' => 'new-secret-123',
        ])->assertSessionHasErrors('otp_code');

        // Expired OTP fails
        $otp_record->update(['expires_at' => now()->subMinute()]);

        $this->post(route('otp.forgot_password.reset'), [
            'email' => $user->email,
            'otp_code' => $captured_otp,
            'password' => 'new-secret-123',
            'password_confirmation' => 'new-secret-123',
        ])->assertSessionHasErrors('otp_code');

        // Restore expiry and reset successfully
        $otp_record->update(['expires_at' => now()->addMinutes(10)]);

        $this->post(route('otp.forgot_password.reset'), [
            'email' => $user->email,
            'otp_code' => $captured_otp,
            'password' => 'new-secret-123',
            'password_confirmation' => 'new-secret-123',
        ])
            ->assertSessionHasNoErrors()
            ->assertRedirect(route('login'));

        $user->refresh();
        $otp_record->refresh();

        $this->assertTrue(Hash::check('new-secret-123', $user->password));
        $this->assertNotNull($otp_record->used_at);

        // Reusing the same OTP must fail
        $this->post(route('otp.forgot_password.reset'), [
            'email' => $user->email,
            'otp_code' => $captured_otp,
            'password' => 'another-secret-123',
            'password_confirmation' => 'another-secret-123',
        ])->assertSessionHasErrors('otp_code');
    }

    public function test_authenticated_user_and_admin_can_change_password_via_otp(): void
    {
        Mail::fake();

        $user = User::factory()->create(['role' => 'user']);
        $admin = User::factory()->create(['role' => 'admin']);

        foreach ([$user, $admin] as $account) {
            $this->actingAs($account)
                ->get(route('otp.change_password.create'))
                ->assertOk()
                ->assertSee('Kirim 6-Digit Kode OTP ke Email Anda')
                ->assertSee($account->email);

            $this->actingAs($account)
                ->post(route('otp.change_password.send'))
                ->assertRedirect(route('otp.change_password.create'));

            $captured_otp = null;

            Mail::assertSent(SendOtpMail::class, function (SendOtpMail $mail) use ($account, &$captured_otp): bool {
                if ($mail->hasTo($account->email) && $mail->purpose === 'change_password') {
                    $captured_otp = $mail->otp_code;

                    return true;
                }

                return false;
            });

            $this->actingAs($account)
                ->put(route('otp.change_password.update'), [
                    'otp_code' => $captured_otp,
                    'password' => 'updated-pass-2026',
                    'password_confirmation' => 'updated-pass-2026',
                ])
                ->assertSessionHasNoErrors()
                ->assertRedirect(route('otp.change_password.create'));

            $account->refresh();
            $this->assertTrue(Hash::check('updated-pass-2026', $account->password));
        }
    }
}
