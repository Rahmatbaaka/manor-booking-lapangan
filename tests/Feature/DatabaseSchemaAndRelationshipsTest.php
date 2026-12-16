<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Court;
use App\Models\PaymentMethod;
use App\Models\SportCategory;
use App\Models\User;
use App\Models\VenueSetting;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSchemaAndRelationshipsTest extends TestCase
{
    use RefreshDatabase;

    public function test_all_required_tables_and_columns_exist(): void
    {
        $this->assertTrue(Schema::hasColumns('users', [
            'id', 'name', 'email', 'phone_number', 'role', 'password', 'created_at', 'updated_at',
        ]));

        $this->assertTrue(Schema::hasColumns('venue_settings', [
            'id', 'venue_name', 'description', 'address', 'google_maps_url',
            'open_time', 'close_time', 'contact_whatsapp', 'created_at', 'updated_at',
        ]));

        $this->assertTrue(Schema::hasColumns('sport_categories', [
            'id', 'name', 'slug', 'description', 'is_active', 'created_at', 'updated_at',
        ]));

        $this->assertTrue(Schema::hasColumns('courts', [
            'id', 'sport_category_id', 'court_name', 'hourly_rate',
            'facilities', 'image_path', 'status', 'created_at', 'updated_at',
        ]));

        $this->assertTrue(Schema::hasColumns('payment_methods', [
            'id', 'provider_name', 'account_number', 'account_holder_name',
            'is_active', 'created_at', 'updated_at',
        ]));

        $this->assertTrue(Schema::hasColumns('bookings', [
            'id', 'invoice_code', 'user_id', 'court_id', 'payment_method_id',
            'booking_date', 'start_time', 'end_time', 'duration_hours',
            'total_price', 'payment_proof_path', 'status', 'admin_note',
            'payment_deadline', 'verified_by', 'verified_at', 'created_at', 'updated_at',
        ]));
    }

    public function test_database_seeder_populates_initial_data_idempotently(): void
    {
        $this->seed(DatabaseSeeder::class);
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@manor.test')->first();
        $user = User::where('email', 'user@manor.test')->first();

        $this->assertNotNull($admin);
        $this->assertTrue($admin->is_admin());
        $this->assertNotNull($user);
        $this->assertTrue($user->is_user());

        $this->assertDatabaseHas('venue_settings', [
            'venue_name' => 'Manor Booking Lapangan',
        ]);

        $category = SportCategory::where('slug', 'basket')->first();
        $this->assertNotNull($category);
        $this->assertSame('Basket', $category->name);
        $this->assertCount(2, $category->courts);
        $this->assertEqualsCanonicalizing(
            ['Lapangan Basket A', 'Lapangan Basket B'],
            $category->courts->pluck('court_name')->all()
        );

        $this->assertSame(3, PaymentMethod::count());
        $this->assertEqualsCanonicalizing(
            ['Transfer Bank', 'GoPay', 'ShopeePay'],
            PaymentMethod::pluck('provider_name')->all()
        );
    }

    public function test_eloquent_relationships_work_correctly(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('email', 'admin@manor.test')->firstOrFail();
        $user = User::where('email', 'user@manor.test')->firstOrFail();
        $category = SportCategory::where('slug', 'basket')->firstOrFail();
        $court = Court::where('court_name', 'Lapangan Basket A')->firstOrFail();
        $payment_method = PaymentMethod::where('provider_name', 'GoPay')->firstOrFail();

        $booking = Booking::create([
            'invoice_code' => 'MNR-20261216-0001',
            'user_id' => $user->id,
            'court_id' => $court->id,
            'payment_method_id' => $payment_method->id,
            'booking_date' => '2026-12-17',
            'start_time' => '09:00:00',
            'end_time' => '11:00:00',
            'duration_hours' => 2,
            'total_price' => 200000,
            'status' => 'approved',
            'payment_deadline' => now()->addMinutes(30),
            'verified_by' => $admin->id,
            'verified_at' => now(),
        ]);

        $this->assertTrue($booking->user->is($user));
        $this->assertTrue($booking->court->is($court));
        $this->assertTrue($booking->payment_method->is($payment_method));
        $this->assertTrue($booking->verifier->is($admin));

        $this->assertTrue($court->sport_category->is($category));
        $this->assertCount(1, $court->bookings);
        $this->assertCount(1, $user->bookings);
        $this->assertCount(1, $admin->verified_bookings);
        $this->assertCount(1, $payment_method->bookings);
        $this->assertCount(1, $category->bookings);

        $this->assertInstanceOf(VenueSetting::class, VenueSetting::first());
    }
}
