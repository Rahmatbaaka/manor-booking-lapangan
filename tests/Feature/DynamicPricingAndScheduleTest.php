<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\PaymentMethod;
use App\Models\User;
use App\Services\BookingService;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DynamicPricingAndScheduleTest extends TestCase
{
    use RefreshDatabase;

    public function test_operating_hours_differ_between_weekday_and_weekend(): void
    {
        $this->seed(DatabaseSeeder::class);
        $service = app(BookingService::class);

        // Monday 2026-12-21 -> 15:00 - 22:00
        $monday = Carbon::parse('2026-12-21');
        $weekday_hours = $service->get_operating_hours($monday);
        $this->assertSame(15, $weekday_hours['open_hour']);
        $this->assertSame(22, $weekday_hours['close_hour']);
        $this->assertFalse($weekday_hours['is_weekend']);

        // Saturday 2026-12-19 -> 07:00 - 22:00
        $saturday = Carbon::parse('2026-12-19');
        $weekend_hours = $service->get_operating_hours($saturday);
        $this->assertSame(7, $weekend_hours['open_hour']);
        $this->assertSame(22, $weekend_hours['close_hour']);
        $this->assertTrue($weekend_hours['is_weekend']);

        // Home matrix shows 7 slots on Monday (15..21) and 15 slots on Saturday (07..21)
        $this->get(route('home', ['date' => '2026-12-21']))
            ->assertOk()
            ->assertViewHas('time_slots', fn (array $slots): bool => count($slots) === 7);

        $this->get(route('home', ['date' => '2026-12-19']))
            ->assertOk()
            ->assertViewHas('time_slots', fn (array $slots): bool => count($slots) === 15);
    }

    public function test_booking_outside_operating_hours_or_non_round_minute_is_rejected(): void
    {
        $this->travelTo(Carbon::create(2026, 12, 17, 10, 0, 0));
        $this->seed(DatabaseSeeder::class);

        $user = User::where('email', 'user@manor.test')->firstOrFail();
        $court = Court::firstOrFail();

        // Monday 2026-12-21 at 14:00 is before 15:00 weekday opening -> rejected
        $this->actingAs($user)
            ->post(route('user.bookings.store'), [
                'court_id' => $court->id,
                'booking_date' => '2026-12-21',
                'start_time' => '14:00',
                'duration_hours' => 1,
            ])
            ->assertSessionHasErrors('start_time');

        // Non-round minute (15:30) -> rejected
        $this->actingAs($user)
            ->post(route('user.bookings.store'), [
                'court_id' => $court->id,
                'booking_date' => '2026-12-21',
                'start_time' => '15:30',
                'duration_hours' => 1,
            ])
            ->assertSessionHasErrors('start_time');

        // Saturday 2026-12-19 at 07:00 is valid weekend opening -> accepted
        $this->actingAs($user)
            ->post(route('user.bookings.store'), [
                'court_id' => $court->id,
                'booking_date' => '2026-12-19',
                'start_time' => '07:00',
                'duration_hours' => 1,
            ])
            ->assertRedirect();
    }

    public function test_day_night_rate_boundaries_and_cross_boundary_calculation_and_ignores_client_price(): void
    {
        $this->travelTo(Carbon::create(2026, 12, 17, 10, 0, 0));
        $this->seed(DatabaseSeeder::class);

        $service = app(BookingService::class);
        $this->assertSame(75000, $service->calculate_booking_price(17, 18));
        $this->assertSame(100000, $service->calculate_booking_price(18, 19));
        $this->assertSame(350000, $service->calculate_booking_price(16, 20));

        $user = User::where('email', 'user@manor.test')->firstOrFail();
        $court = Court::firstOrFail();

        // Cross-rate booking 16:00-20:00 on Monday 2026-12-21 with manipulated total_price=1
        $this->actingAs($user)
            ->post(route('user.bookings.store'), [
                'court_id' => $court->id,
                'booking_date' => '2026-12-21',
                'start_time' => '16:00',
                'duration_hours' => 4,
                'total_price' => 1,
            ])
            ->assertRedirect();

        $booking = Booking::firstOrFail();
        $this->assertSame(350000, $booking->total_price);
    }

    public function test_concurrent_users_cannot_book_same_slot_and_expired_upload_is_rejected(): void
    {
        Storage::fake('public');
        $this->travelTo(Carbon::create(2026, 12, 17, 10, 0, 0));
        $this->seed(DatabaseSeeder::class);

        $user_1 = User::where('email', 'user@manor.test')->firstOrFail();
        $user_2 = User::factory()->create(['role' => 'user']);
        $court = Court::firstOrFail();
        $payment_method = PaymentMethod::firstOrFail();

        // User 1 books 17:00-19:00 on 2026-12-21
        $this->actingAs($user_1)
            ->post(route('user.bookings.store'), [
                'court_id' => $court->id,
                'booking_date' => '2026-12-21',
                'start_time' => '17:00',
                'duration_hours' => 2,
            ])
            ->assertRedirect();

        // User 2 tries to book 18:00-19:00 on 2026-12-21 -> blocked
        $this->actingAs($user_2)
            ->post(route('user.bookings.store'), [
                'court_id' => $court->id,
                'booking_date' => '2026-12-21',
                'start_time' => '18:00',
                'duration_hours' => 1,
            ])
            ->assertSessionHasErrors('start_time');

        // Simulate payment_deadline expired before User 1 uploads proof
        $booking = Booking::firstOrFail();
        $booking->update(['payment_deadline' => now()->subMinute()]);

        $this->actingAs($user_1)
            ->post(route('user.bookings.upload_payment', $booking), [
                'payment_method_id' => $payment_method->id,
                'payment_proof' => UploadedFile::fake()->image('late.jpg'),
            ])
            ->assertSessionHasErrors('payment_proof');

        $this->assertSame('expired', $booking->refresh()->status);
    }
}
