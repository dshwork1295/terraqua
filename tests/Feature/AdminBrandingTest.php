<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AdminBrandingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_login_page_uses_the_terraqua_logo_and_copy(): void
    {
        $this->get('/admin/login')
            ->assertOk()
            ->assertSee('images/terraqua/wordmark-900.png', false)
            ->assertSee('images/terraqua/wordmark-white-900.png', false)
            ->assertSee('Masuk ke Panel Terraqua')
            ->assertSee('Kembali ke situs Terraqua')
            ->assertSee('height: 1.75rem', false);
    }

    public function test_dashboard_uses_the_terraqua_logo_and_heading(): void
    {
        $admin = User::factory()->admin()->create();

        $this->actingAs($admin)
            ->get('/admin')
            ->assertOk()
            ->assertSee('Dashboard Terraqua')
            ->assertSee('images/terraqua/wordmark-900.png', false)
            ->assertSee('height: 1.5rem', false);
    }
}
