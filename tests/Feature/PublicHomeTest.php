<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\PaymentMethod;
use App\Models\SportCategory;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicHomeTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_view_public_home_with_venue_courts_and_co_branding(): void
    {
        $this->seed(DatabaseSeeder::class);

        $response = $this->get(route('home'));

        $response->assertOk()
            ->assertSee('Manor Booking Lapangan')
            ->assertSee('Dikelola oleh Manajemen Olahraga')
            ->assertSee('FIKK UNESA')
            ->assertSee('logo_manor.webp')
            ->assertSee('logo_fikk.webp')
            ->assertSee('logo_unesa.webp')
            ->assertSee('https://maps.google.com/?q=FIKK+UNESA+Lidah+Wetan+Surabaya')
            ->assertSee('Lapangan Basket A')
            ->assertSee('Lapangan Basket B')
            ->assertSee('Rp 75.000 (Siang)')
            ->assertSee('Rp 100.000 (Malam)')
            ->assertSee('Matriks Cek Jadwal Harian');
    }

    public function test_public_schedule_matrix_filters_by_date_and_reflects_booking_statuses(): void
    {
        $this->seed(DatabaseSeeder::class);

        $user = User::where('email', 'user@manor.test')->firstOrFail();
        $court_a = Court::where('court_name', 'Lapangan Basket A')->firstOrFail();
        $court_b = Court::where('court_name', 'Lapangan Basket B')->firstOrFail();
        $payment_method = PaymentMethod::firstOrFail();

        $target_date = '2026-12-20';

        // Approved booking on Court A: 08:00 - 10:00 -> TERBOOKING
        Booking::create([
            'invoice_code' => 'MNR-20261220-0001',
            'user_id' => $user->id,
            'court_id' => $court_a->id,
            'payment_method_id' => $payment_method->id,
            'booking_date' => $target_date,
            'start_time' => '08:00:00',
            'end_time' => '10:00:00',
            'duration_hours' => 2,
            'total_price' => 200000,
            'status' => 'approved',
        ]);

        // Waiting verification on Court A: 10:00 - 11:00 -> PROSES BAYAR
        Booking::create([
            'invoice_code' => 'MNR-20261220-0002',
            'user_id' => $user->id,
            'court_id' => $court_a->id,
            'payment_method_id' => $payment_method->id,
            'booking_date' => $target_date,
            'start_time' => '10:00:00',
            'end_time' => '11:00:00',
            'duration_hours' => 1,
            'total_price' => 100000,
            'status' => 'waiting_verification',
        ]);

        // Rejected booking on Court A: 11:00 - 12:00 -> must NOT lock slot (remains TERSEDIA)
        Booking::create([
            'invoice_code' => 'MNR-20261220-0003',
            'user_id' => $user->id,
            'court_id' => $court_a->id,
            'payment_method_id' => $payment_method->id,
            'booking_date' => $target_date,
            'start_time' => '11:00:00',
            'end_time' => '12:00:00',
            'duration_hours' => 1,
            'total_price' => 100000,
            'status' => 'rejected',
        ]);

        // Expired pending_payment on Court A: 12:00 - 13:00 -> must NOT lock slot
        Booking::create([
            'invoice_code' => 'MNR-20261220-0004',
            'user_id' => $user->id,
            'court_id' => $court_a->id,
            'payment_method_id' => $payment_method->id,
            'booking_date' => $target_date,
            'start_time' => '12:00:00',
            'end_time' => '13:00:00',
            'duration_hours' => 1,
            'total_price' => 100000,
            'status' => 'pending_payment',
            'payment_deadline' => now()->subMinutes(5),
        ]);

        $court_b->update(['status' => 'maintenance']);

        $response = $this->get(route('home', ['date' => $target_date]));

        $response->assertOk()
            ->assertViewHas('selected_date', $target_date)
            ->assertViewHas('schedule_matrix', function (array $matrix) use ($court_a, $court_b): bool {
                return $matrix[$court_a->id]['08:00:00'] === 'booked'
                    && $matrix[$court_a->id]['09:00:00'] === 'booked'
                    && $matrix[$court_a->id]['10:00:00'] === 'pending'
                    && $matrix[$court_a->id]['11:00:00'] === 'available'
                    && $matrix[$court_a->id]['12:00:00'] === 'available'
                    && $matrix[$court_b->id]['08:00:00'] === 'maintenance';
            })
            ->assertSee('TERBOOKING')
            ->assertSee('PROSES BAYAR')
            ->assertSee('TERSEDIA')
            ->assertSee('MAINTENANCE');
    }

    public function test_public_home_filters_courts_by_category_slug(): void
    {
        $this->seed(DatabaseSeeder::class);

        $futsal = SportCategory::create([
            'name' => 'Futsal',
            'slug' => 'futsal',
            'is_active' => true,
        ]);

        Court::create([
            'sport_category_id' => $futsal->id,
            'court_name' => 'Lapangan Futsal 1',
            'hourly_rate' => 150000,
            'status' => 'available',
        ]);

        $response = $this->get(route('home', ['category' => 'futsal']));

        $response->assertOk()
            ->assertViewHas('courts', function ($courts): bool {
                return $courts->count() === 1
                    && $courts->first()->court_name === 'Lapangan Futsal 1';
            });
    }
}
