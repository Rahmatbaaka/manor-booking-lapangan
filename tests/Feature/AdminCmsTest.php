<?php

namespace Tests\Feature;

use App\Models\Court;
use App\Models\PaymentMethod;
use App\Models\SportCategory;
use App\Models\User;
use App\Models\VenueSetting;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminCmsTest extends TestCase
{
    use RefreshDatabase;

    private function create_admin(): User
    {
        return User::factory()->create([
            'email' => 'admin@manor.test',
            'role' => 'admin',
        ]);
    }

    private function create_user(): User
    {
        return User::factory()->create([
            'email' => 'user@manor.test',
            'role' => 'user',
        ]);
    }

    public function test_login_redirects_admin_and_user_to_respective_dashboards(): void
    {
        $admin = $this->create_admin();
        $user = $this->create_user();

        $admin_response = $this->post('/login', [
            'email' => $admin->email,
            'password' => 'password',
        ]);
        $admin_response->assertRedirect(route('admin.dashboard', absolute: false));
        $this->post('/logout');

        $user_response = $this->post('/login', [
            'email' => $user->email,
            'password' => 'password',
        ]);
        $user_response->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_ensure_user_role_blocks_non_admin_from_admin_routes(): void
    {
        $user = $this->create_user();

        $this->get('/admin')->assertRedirect(route('login'));

        $this->actingAs($user)->get('/admin')->assertForbidden();
        $this->actingAs($user)->get('/admin/venue-settings')->assertForbidden();
        $this->actingAs($user)->get('/admin/sport-categories')->assertForbidden();
        $this->actingAs($user)->get('/admin/courts')->assertForbidden();
        $this->actingAs($user)->get('/admin/payment-methods')->assertForbidden();

        $admin = $this->create_admin();
        $this->actingAs($admin)->get('/dashboard')->assertRedirect(route('admin.dashboard'));
        $this->actingAs($admin)->get('/admin')->assertOk();
    }

    public function test_admin_can_view_dashboard_and_update_venue_settings(): void
    {
        $admin = $this->create_admin();
        VenueSetting::create([
            'venue_name' => 'Manor Booking Lapangan',
            'address' => 'Kampus UNESA Lidah Wetan',
            'open_time' => '08:00:00',
            'close_time' => '22:00:00',
        ]);

        $this->actingAs($admin)
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Manor Booking Lapangan');

        $this->actingAs($admin)
            ->get(route('admin.venue_settings.edit'))
            ->assertOk();

        $response = $this->actingAs($admin)
            ->put(route('admin.venue_settings.update'), [
                'venue_name' => 'Manor Sport Arena FIKK',
                'description' => 'Arena resmi FIKK UNESA.',
                'address' => 'Jl. Lidah Wetan Surabaya',
                'google_maps_url' => 'https://maps.google.com/?q=UNESA',
                'open_time' => '07:00',
                'close_time' => '23:00',
                'contact_whatsapp' => '6281234567890',
            ]);

        $response->assertRedirect(route('admin.venue_settings.edit'));

        $this->assertDatabaseHas('venue_settings', [
            'venue_name' => 'Manor Sport Arena FIKK',
            'open_time' => '07:00:00',
            'close_time' => '23:00:00',
        ]);
    }

    public function test_admin_can_perform_crud_on_sport_categories(): void
    {
        $admin = $this->create_admin();

        $this->actingAs($admin)
            ->post(route('admin.sport_categories.store'), [
                'name' => 'Futsal',
                'description' => 'Lapangan futsal indoor.',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.sport_categories.index'));

        $category = SportCategory::where('slug', 'futsal')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('admin.sport_categories.edit', $category))
            ->assertOk();

        $this->actingAs($admin)
            ->put(route('admin.sport_categories.update', $category), [
                'name' => 'Futsal Indoor',
                'slug' => 'futsal-indoor',
                'description' => 'Diperbarui',
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.sport_categories.index'));

        $this->assertDatabaseHas('sport_categories', [
            'id' => $category->id,
            'name' => 'Futsal Indoor',
            'slug' => 'futsal-indoor',
            'is_active' => false,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.sport_categories.destroy', $category))
            ->assertRedirect(route('admin.sport_categories.index'));

        $this->assertDatabaseMissing('sport_categories', ['id' => $category->id]);
    }

    public function test_admin_can_perform_crud_on_courts_with_image_upload(): void
    {
        Storage::fake('public');
        $admin = $this->create_admin();
        $category = SportCategory::create([
            'name' => 'Basket',
            'slug' => 'basket',
            'is_active' => true,
        ]);

        $first_image = UploadedFile::fake()->image('basket-a.jpg', 800, 600);

        $this->actingAs($admin)
            ->post(route('admin.courts.store'), [
                'sport_category_id' => $category->id,
                'court_name' => 'Lapangan Basket A',
                'hourly_rate' => 120000,
                'facilities' => 'Ring FIBA, Lampu LED',
                'status' => 'available',
                'image' => $first_image,
            ])
            ->assertRedirect(route('admin.courts.index'));

        $court = Court::where('court_name', 'Lapangan Basket A')->firstOrFail();
        $this->assertNotNull($court->image_path);
        Storage::disk('public')->assertExists($court->image_path);

        $old_path = $court->image_path;
        $new_image = UploadedFile::fake()->image('basket-a-new.webp', 800, 600);

        $this->actingAs($admin)
            ->put(route('admin.courts.update', $court), [
                'sport_category_id' => $category->id,
                'court_name' => 'Lapangan Basket A Renovasi',
                'hourly_rate' => 150000,
                'facilities' => 'Ring FIBA Pro',
                'status' => 'maintenance',
                'image' => $new_image,
            ])
            ->assertRedirect(route('admin.courts.index'));

        $court->refresh();
        $this->assertSame('Lapangan Basket A Renovasi', $court->court_name);
        $this->assertSame(150000, $court->hourly_rate);
        $this->assertSame('maintenance', $court->status);
        Storage::disk('public')->assertMissing($old_path);
        Storage::disk('public')->assertExists($court->image_path);

        $updated_path = $court->image_path;

        $this->actingAs($admin)
            ->delete(route('admin.courts.destroy', $court))
            ->assertRedirect(route('admin.courts.index'));

        $this->assertDatabaseMissing('courts', ['id' => $court->id]);
        Storage::disk('public')->assertMissing($updated_path);
    }

    public function test_admin_can_perform_crud_on_payment_methods(): void
    {
        $admin = $this->create_admin();

        $this->actingAs($admin)
            ->post(route('admin.payment_methods.store'), [
                'provider_name' => 'QRIS Manor',
                'account_number' => '9900112233',
                'account_holder_name' => 'Manor FIKK UNESA',
                'is_active' => '1',
            ])
            ->assertRedirect(route('admin.payment_methods.index'));

        $method = PaymentMethod::where('provider_name', 'QRIS Manor')->firstOrFail();

        $this->actingAs($admin)
            ->put(route('admin.payment_methods.update', $method), [
                'provider_name' => 'QRIS FIKK',
                'account_number' => '9900112244',
                'account_holder_name' => 'Manor FIKK UNESA',
                'is_active' => '0',
            ])
            ->assertRedirect(route('admin.payment_methods.index'));

        $this->assertDatabaseHas('payment_methods', [
            'id' => $method->id,
            'provider_name' => 'QRIS FIKK',
            'account_number' => '9900112244',
            'is_active' => false,
        ]);

        $this->actingAs($admin)
            ->delete(route('admin.payment_methods.destroy', $method))
            ->assertRedirect(route('admin.payment_methods.index'));

        $this->assertDatabaseMissing('payment_methods', ['id' => $method->id]);
    }
}
