<?php

namespace Tests\Feature;

use App\Models\User;
use App\UserRole;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CmsAccessTest extends TestCase
{
    use RefreshDatabase;

    public function test_guests_are_redirected_to_the_cms_login_page(): void
    {
        $this->get('/admin')->assertRedirect('/admin/login');
    }

    public function test_cms_accounts_are_created_with_exactly_one_role(): void
    {
        $admin = User::factory()->admin()->create();
        $publikasi = User::factory()->publikasi()->create();

        $this->assertSame(UserRole::Admin, $admin->role);
        $this->assertTrue($admin->isAdmin());
        $this->assertSame(UserRole::Publikasi, $publikasi->role);
        $this->assertTrue($publikasi->isPublikasi());
    }

    public function test_accounts_without_mfa_are_forced_to_set_it_up(): void
    {
        $user = User::factory()->admin()->create();

        $this->actingAs($user)
            ->get('/admin')
            ->assertRedirect('/admin/multi-factor-authentication/set-up');
    }

    public function test_accounts_with_mfa_enabled_can_reach_the_dashboard(): void
    {
        $user = User::factory()->admin()->create();
        $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        $this->actingAs($user)
            ->get('/admin')
            ->assertOk();
    }

    public function test_inactive_accounts_cannot_reach_the_dashboard(): void
    {
        $user = User::factory()->admin()->inactive()->create();

        $this->actingAs($user)
            ->get('/admin')
            ->assertForbidden();
    }

    public function test_the_login_page_is_publicly_available(): void
    {
        $this->get('/admin/login')->assertOk();
    }
}
