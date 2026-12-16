<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\PaymentMethod;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SecurityAuditTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_role_is_protected_from_mass_assignment(): void
    {
        $created_user = User::create([
            'name' => 'Attacker',
            'email' => 'attacker@example.com',
            'phone_number' => '08123456789',
            'role' => 'admin',
            'password' => 'password123',
        ]);

        $created_user->refresh();
        $this->assertSame('user', $created_user->role);

        $created_user->update(['role' => 'admin']);
        $created_user->refresh();
        $this->assertSame('user', $created_user->role);
    }

    public function test_otp_routes_have_throttle_middleware_and_htaccess_disables_indexes(): void
    {
        $otp_route_names = [
            'otp.forgot_password.send',
            'otp.forgot_password.reset',
            'otp.change_password.send',
            'otp.change_password.update',
        ];

        foreach ($otp_route_names as $route_name) {
            $route = Route::getRoutes()->getByName($route_name);
            $this->assertNotNull($route, "Route {$route_name} should exist.");
            $this->assertContains('throttle:6,1', $route->gatherMiddleware());
        }

        $htaccess_content = file_get_contents(public_path('.htaccess'));
        $this->assertIsString($htaccess_content);
        $this->assertStringContainsString('Options -Indexes', $htaccess_content);
    }

    public function test_user_booking_controller_blocks_idor_across_all_booking_endpoints(): void
    {
        Storage::fake('public');
        $this->seed(DatabaseSeeder::class);

        $owner = User::where('email', 'user@manor.test')->firstOrFail();
        $other_user = User::factory()->create(['role' => 'user']);
        $court = Court::firstOrFail();
        $payment_method = PaymentMethod::firstOrFail();

        $booking = Booking::create([
            'invoice_code' => 'MNR-20261225-0001',
            'user_id' => $owner->id,
            'court_id' => $court->id,
            'payment_method_id' => $payment_method->id,
            'booking_date' => now()->addDays(5)->toDateString(),
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'duration_hours' => 1,
            'total_price' => 100000,
            'status' => 'approved',
            'payment_deadline' => now()->addMinutes(30),
        ]);

        $this->actingAs($other_user)
            ->get(route('user.bookings.payment', $booking))
            ->assertForbidden();

        $this->actingAs($other_user)
            ->post(route('user.bookings.upload_payment', $booking), [
                'payment_method_id' => $payment_method->id,
                'payment_proof' => UploadedFile::fake()->image('proof.jpg'),
            ])
            ->assertForbidden();

        $this->actingAs($other_user)
            ->get(route('user.bookings.download_receipt', $booking))
            ->assertForbidden();
    }
}
