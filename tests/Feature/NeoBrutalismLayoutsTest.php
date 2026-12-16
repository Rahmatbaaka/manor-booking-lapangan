<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\View;
use Tests\TestCase;

class NeoBrutalismLayoutsTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_layout_renders_for_guest_and_contains_branding_and_theme_toggle(): void
    {
        $html = View::make('layouts.public_layout', [
            'slot' => '<p>Konten Publik</p>',
        ])->render();

        $this->assertStringContainsString('logo_manor.webp', $html);
        $this->assertStringContainsString('logo_fikk.webp', $html);
        $this->assertStringContainsString('logo_unesa.webp', $html);
        $this->assertStringContainsString('Manajemen Olahraga &bull; FIKK UNESA', $html);
        $this->assertStringContainsString("localStorage.getItem('theme')", $html);
        $this->assertStringContainsString('toggle_theme()', $html);
        $this->assertStringContainsString('Konten Publik', $html);
    }

    public function test_theme_defaults_to_light_mode_without_prefers_color_scheme(): void
    {
        $html = View::make('layouts.public_layout', ['slot' => ''])->render();

        $this->assertStringContainsString("localStorage.getItem('theme') === 'dark'", $html);
        $this->assertStringNotContainsString('prefers-color-scheme', $html);
    }

    public function test_login_and_register_pages_use_neo_brutalism_guest_layout(): void
    {
        foreach (['/login', '/register'] as $path) {
            $this->get($path)
                ->assertOk()
                ->assertSee('logo_manor.webp')
                ->assertSee('logo_fikk.webp')
                ->assertSee('logo_unesa.webp')
                ->assertSee('Manajemen Olahraga &bull; FIKK UNESA', false)
                ->assertSee('toggle_theme()')
                ->assertSee('input-brutal')
                ->assertDontSee('border-brutal_yellow');
        }
    }

    public function test_user_layout_renders_for_authenticated_user(): void
    {
        $user = User::factory()->create([
            'name' => 'Penyewa Uji',
            'role' => 'user',
        ]);

        $this->actingAs($user);

        $html = View::make('layouts.user_layout', [
            'slot' => '<p>Konten User</p>',
        ])->render();

        $this->assertStringContainsString('logo_manor.webp', $html);
        $this->assertStringContainsString('logo_fikk.webp', $html);
        $this->assertStringContainsString('logo_unesa.webp', $html);
        $this->assertStringContainsString('Penyewa Uji', $html);
        $this->assertStringContainsString('toggle_theme()', $html);
        $this->assertStringContainsString('Konten User', $html);
    }

    public function test_admin_layout_renders_for_authenticated_admin(): void
    {
        $admin = User::factory()->create([
            'name' => 'Admin Uji',
            'role' => 'admin',
        ]);

        $this->actingAs($admin);

        $html = View::make('layouts.admin_layout', [
            'slot' => '<p>Konten Admin</p>',
            'page_title' => 'Dashboard CMS',
        ])->render();

        $this->assertStringContainsString('logo_manor.webp', $html);
        $this->assertStringContainsString('logo_fikk.webp', $html);
        $this->assertStringContainsString('logo_unesa.webp', $html);
        $this->assertStringContainsString('CMS ADMIN', $html);
        $this->assertStringContainsString('Dashboard CMS', $html);
        $this->assertStringContainsString('toggle_theme()', $html);
        $this->assertStringContainsString('Konten Admin', $html);
    }
}
