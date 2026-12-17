<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\CourtUnavailability;
use App\Models\User;
use App\Services\BookingService;
use Carbon\Carbon;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Tests\TestCase;

class BookingRulesAndUnavailabilityTest extends TestCase
{
    use RefreshDatabase;

    public function test_h_minus_1_hour_rule_rejects_late_bookings_and_marks_home_slots_closed(): void
    {
        $this->travelTo(Carbon::create(2026, 12, 16, 15, 15, 0));

        $this->seed(DatabaseSeeder::class);

        $user = User::where('email', 'user@manor.test')->firstOrFail();
        $court_a = Court::where('court_name', 'Lapangan Basket A')->firstOrFail();
        $today = now()->toDateString();

        // 16:00 is only 45 minutes away (< H-1 hour from 15:15) -> must be rejected
        $this->actingAs($user)
            ->post(route('user.bookings.store'), [
                'court_id' => $court_a->id,
                'booking_date' => $today,
                'start_time' => '16:00',
                'duration_hours' => 1,
            ])
            ->assertSessionHasErrors('start_time');

        // Direct service call must also reject < H-1 hour
        try {
            app(BookingService::class)->create_booking($user, [
                'court_id' => $court_a->id,
                'booking_date' => $today,
                'start_time' => '16:00',
                'duration_hours' => 1,
            ]);
            $this->fail('Expected ValidationException was not thrown.');
        } catch (ValidationException $exception) {
            $this->assertArrayHasKey('start_time', $exception->errors());
        }

        // 17:00 is 1h 45m away (>= H-1 hour) -> must succeed
        $this->actingAs($user)
            ->post(route('user.bookings.store'), [
                'court_id' => $court_a->id,
                'booking_date' => $today,
                'start_time' => '17:00',
                'duration_hours' => 1,
            ])
            ->assertRedirect();

        $this->assertSame(1, Booking::count());

        // Public home matrix marks 15:00 & 16:00 as closed ('TUTUP (H-1 JAM)'), 18:00 as available
        $this->get(route('home', ['date' => $today]))
            ->assertOk()
            ->assertSee('TUTUP (H-1 JAM)')
            ->assertViewHas('schedule_matrix', function (array $matrix) use ($court_a): bool {
                return $matrix[$court_a->id]['15:00:00'] === 'closed'
                    && $matrix[$court_a->id]['16:00:00'] === 'closed'
                    && $matrix[$court_a->id]['18:00:00'] === 'available';
            });
    }

    public function test_admin_can_manage_court_unavailabilities_and_block_bookings(): void
    {
        $this->travelTo(Carbon::create(2026, 12, 16, 9, 0, 0));

        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@manor.test')->firstOrFail();
        $user = User::where('email', 'user@manor.test')->firstOrFail();
        $court_a = Court::where('court_name', 'Lapangan Basket A')->firstOrFail();
        $court_b = Court::where('court_name', 'Lapangan Basket B')->firstOrFail();
        $target_date = '2026-12-21';

        // Non-admin cannot access /admin/unavailabilities
        $this->actingAs($user)
            ->get(route('admin.unavailabilities.index'))
            ->assertForbidden();

        // Admin blocks Court A on 2026-12-21 15:00 - 18:00 for Kegiatan FIKK
        $this->actingAs($admin)
            ->post(route('admin.unavailabilities.store'), [
                'court_id' => $court_a->id,
                'unavailable_date' => $target_date,
                'start_time' => '15:00',
                'end_time' => '18:00',
                'reason' => 'Kegiatan FIKK',
            ])
            ->assertRedirect(route('admin.unavailabilities.index'));

        // Admin blocks ALL courts (court_id = null) on 2026-12-21 19:00 - 21:00 for Turnamen
        $this->actingAs($admin)
            ->post(route('admin.unavailabilities.store'), [
                'court_id' => '',
                'unavailable_date' => $target_date,
                'start_time' => '19:00',
                'end_time' => '21:00',
                'reason' => 'Turnamen',
            ])
            ->assertRedirect(route('admin.unavailabilities.index'));

        $this->actingAs($admin)
            ->get(route('admin.unavailabilities.index'))
            ->assertOk()
            ->assertSee('Kegiatan FIKK')
            ->assertSee('Turnamen')
            ->assertSee('SEMUA LAPANGAN');

        // Public matrix marks blocked slots as 'blocked' ('DIBLOKIR / KEGIATAN')
        $this->get(route('home', ['date' => $target_date]))
            ->assertOk()
            ->assertSee('DIBLOKIR / KEGIATAN')
            ->assertViewHas('schedule_matrix', function (array $matrix) use ($court_a, $court_b): bool {
                return $matrix[$court_a->id]['15:00:00'] === 'blocked'
                    && $matrix[$court_a->id]['17:00:00'] === 'blocked'
                    && $matrix[$court_b->id]['15:00:00'] === 'available'
                    && $matrix[$court_a->id]['19:00:00'] === 'blocked'
                    && $matrix[$court_b->id]['19:00:00'] === 'blocked';
            });

        // User trying to book Court A at 16:00 is rejected
        $this->actingAs($user)
            ->post(route('user.bookings.store'), [
                'court_id' => $court_a->id,
                'booking_date' => $target_date,
                'start_time' => '16:00',
                'duration_hours' => 1,
            ])
            ->assertSessionHasErrors('start_time');

        // User trying to book Court B at 19:00 (global block) is also rejected
        $this->actingAs($user)
            ->post(route('user.bookings.store'), [
                'court_id' => $court_b->id,
                'booking_date' => $target_date,
                'start_time' => '19:00',
                'duration_hours' => 1,
            ])
            ->assertSessionHasErrors('start_time');

        // Admin deletes the Court A block -> slot 16:00 opens again
        $court_a_block = CourtUnavailability::where('court_id', $court_a->id)->firstOrFail();

        $this->actingAs($admin)
            ->delete(route('admin.unavailabilities.destroy', $court_a_block))
            ->assertRedirect(route('admin.unavailabilities.index'));

        $this->actingAs($user)
            ->post(route('user.bookings.store'), [
                'court_id' => $court_a->id,
                'booking_date' => $target_date,
                'start_time' => '16:00',
                'duration_hours' => 1,
            ])
            ->assertRedirect();

        $this->assertSame(1, Booking::count());
    }
}
