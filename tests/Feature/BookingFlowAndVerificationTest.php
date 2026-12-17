<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\PaymentMethod;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BookingFlowAndVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function seed_base_data(): array
    {
        $this->seed(DatabaseSeeder::class);

        return [
            'admin' => User::where('email', 'admin@manor.test')->firstOrFail(),
            'user' => User::where('email', 'user@manor.test')->firstOrFail(),
            'court_a' => Court::where('court_name', 'Lapangan Basket A')->firstOrFail(),
            'court_b' => Court::where('court_name', 'Lapangan Basket B')->firstOrFail(),
            'gopay' => PaymentMethod::where('provider_name', 'GoPay')->firstOrFail(),
            'bank' => PaymentMethod::where('provider_name', 'Transfer Bank')->firstOrFail(),
        ];
    }

    public function test_user_can_create_booking_and_prevent_double_booking_overlap(): void
    {
        $data = $this->seed_base_data();
        $user = $data['user'];
        $other_user = User::factory()->create(['role' => 'user']);
        $court_a = $data['court_a'];
        $booking_date = now()->addDays(2)->toDateString();

        $this->actingAs($user)
            ->get(route('user.bookings.create'))
            ->assertOk();

        // Create initial booking: 09:00 - 11:00 (2 hours)
        $response = $this->actingAs($user)->post(route('user.bookings.store'), [
            'court_id' => $court_a->id,
            'booking_date' => $booking_date,
            'start_time' => '09:00',
            'duration_hours' => 2,
        ]);

        $booking = Booking::firstOrFail();
        $response->assertRedirect(route('user.bookings.payment', $booking));

        $this->assertSame(150000, $booking->total_price);
        $this->assertSame('pending_payment', $booking->status);
        $this->assertStringStartsWith('MNR-', $booking->invoice_code);
        $this->assertNotNull($booking->payment_deadline);

        // Overlapping booking (10:00 - 12:00) must be blocked
        $this->actingAs($other_user)
            ->post(route('user.bookings.store'), [
                'court_id' => $court_a->id,
                'booking_date' => $booking_date,
                'start_time' => '10:00',
                'duration_hours' => 2,
            ])
            ->assertSessionHasErrors('start_time');

        // Exact boundary adjacent booking (11:00 - 12:00) must succeed
        $this->actingAs($other_user)
            ->post(route('user.bookings.store'), [
                'court_id' => $court_a->id,
                'booking_date' => $booking_date,
                'start_time' => '11:00',
                'duration_hours' => 1,
            ])
            ->assertRedirect();

        $this->assertSame(2, Booking::count());
    }

    public function test_booking_validates_operational_hours_and_expired_slots_reopen(): void
    {
        $data = $this->seed_base_data();
        $user = $data['user'];
        $court_a = $data['court_a'];
        $booking_date = now()->addDays(2)->toDateString();

        // Outside closing hour (21:00 + 2 hours = 23:00 > 22:00)
        $this->actingAs($user)
            ->post(route('user.bookings.store'), [
                'court_id' => $court_a->id,
                'booking_date' => $booking_date,
                'start_time' => '21:00',
                'duration_hours' => 2,
            ])
            ->assertSessionHasErrors('start_time');

        // Overdue pending_payment booking automatically expires and reopens the slot
        $overdue_booking = Booking::create([
            'invoice_code' => 'MNR-20261216-9999',
            'user_id' => $user->id,
            'court_id' => $court_a->id,
            'booking_date' => $booking_date,
            'start_time' => '14:00:00',
            'end_time' => '15:00:00',
            'duration_hours' => 1,
            'total_price' => 100000,
            'status' => 'pending_payment',
            'payment_deadline' => now()->subMinute(),
        ]);

        $this->actingAs($user)
            ->post(route('user.bookings.store'), [
                'court_id' => $court_a->id,
                'booking_date' => $booking_date,
                'start_time' => '14:00',
                'duration_hours' => 1,
            ])
            ->assertRedirect();

        $overdue_booking->refresh();
        $this->assertSame('expired', $overdue_booking->status);
    }

    public function test_full_payment_verification_and_pdf_receipt_download_flow(): void
    {
        Storage::fake('public');
        $data = $this->seed_base_data();
        $admin = $data['admin'];
        $user = $data['user'];
        $other_user = User::factory()->create(['role' => 'user']);
        $court_a = $data['court_a'];
        $gopay = $data['gopay'];
        $booking_date = now()->addDays(3)->toDateString();

        // 1. User creates booking
        $this->actingAs($user)->post(route('user.bookings.store'), [
            'court_id' => $court_a->id,
            'booking_date' => $booking_date,
            'start_time' => '09:00',
            'duration_hours' => 2,
        ]);

        $booking = Booking::firstOrFail();

        // Receipt cannot be downloaded while pending_payment
        $this->actingAs($user)
            ->get(route('user.bookings.download_receipt', $booking))
            ->assertForbidden();

        // Other user cannot access payment page
        $this->actingAs($other_user)
            ->get(route('user.bookings.payment', $booking))
            ->assertForbidden();

        // 2. User uploads payment proof
        $proof_image = UploadedFile::fake()->image('bukti-gopay.png', 600, 800);

        $this->actingAs($user)
            ->post(route('user.bookings.upload_payment', $booking), [
                'payment_method_id' => $gopay->id,
                'payment_proof' => $proof_image,
            ])
            ->assertRedirect(route('user.bookings.index'));

        $booking->refresh();
        $this->assertSame('waiting_verification', $booking->status);
        $this->assertSame($gopay->id, $booking->payment_method_id);
        $this->assertNotNull($booking->payment_proof_path);
        Storage::disk('public')->assertExists($booking->payment_proof_path);

        // Receipt still cannot be downloaded while waiting_verification
        $this->actingAs($user)
            ->get(route('user.bookings.download_receipt', $booking))
            ->assertForbidden();

        // 3. Admin views booking list & detail with proof preview
        $this->actingAs($admin)
            ->get(route('admin.bookings.index'))
            ->assertOk()
            ->assertSee($booking->invoice_code);

        $this->actingAs($admin)
            ->get(route('admin.bookings.show', $booking))
            ->assertOk()
            ->assertSee($booking->invoice_code)
            ->assertSee('bukti')
            ->assertSee('ACC');

        // 4. Admin approves (ACC) the booking
        $this->actingAs($admin)
            ->patch(route('admin.bookings.approve', $booking), [
                'admin_note' => 'Dana GoPay diterima.',
            ])
            ->assertRedirect(route('admin.bookings.show', $booking));

        $booking->refresh();
        $this->assertSame('approved', $booking->status);
        $this->assertSame($admin->id, $booking->verified_by);
        $this->assertNotNull($booking->verified_at);

        // 5. User can now download the PDF receipt
        $pdf_response = $this->actingAs($user)
            ->get(route('user.bookings.download_receipt', $booking));

        $pdf_response->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        $this->assertStringStartsWith('%PDF-', $pdf_response->getContent());

        // Another user still cannot download someone else's approved receipt
        $this->actingAs($other_user)
            ->get(route('user.bookings.download_receipt', $booking))
            ->assertForbidden();
    }

    public function test_admin_can_reject_booking_and_release_slot(): void
    {
        Storage::fake('public');
        $data = $this->seed_base_data();
        $admin = $data['admin'];
        $user = $data['user'];
        $court_a = $data['court_a'];
        $bank = $data['bank'];
        $booking_date = now()->addDays(4)->toDateString();

        $this->actingAs($user)->post(route('user.bookings.store'), [
            'court_id' => $court_a->id,
            'booking_date' => $booking_date,
            'start_time' => '15:00',
            'duration_hours' => 1,
        ]);

        $booking = Booking::firstOrFail();

        $this->actingAs($user)->post(route('user.bookings.upload_payment', $booking), [
            'payment_method_id' => $bank->id,
            'payment_proof' => UploadedFile::fake()->image('blur.jpg'),
        ]);

        // Reject requires admin_note
        $this->actingAs($admin)
            ->patch(route('admin.bookings.reject', $booking), [
                'admin_note' => '',
            ])
            ->assertSessionHasErrors('admin_note');

        $this->actingAs($admin)
            ->patch(route('admin.bookings.reject', $booking), [
                'admin_note' => 'Bukti transfer tidak terbaca.',
            ])
            ->assertRedirect(route('admin.bookings.show', $booking));

        $booking->refresh();
        $this->assertSame('rejected', $booking->status);
        $this->assertSame('Bukti transfer tidak terbaca.', $booking->admin_note);

        // Slot 15:00 is now open again for booking
        $this->actingAs($user)
            ->post(route('user.bookings.store'), [
                'court_id' => $court_a->id,
                'booking_date' => $booking_date,
                'start_time' => '15:00',
                'duration_hours' => 1,
            ])
            ->assertRedirect();

        $this->assertSame(2, Booking::count());
    }
}
