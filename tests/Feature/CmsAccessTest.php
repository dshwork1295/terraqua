<?php

namespace Tests\Feature;

use App\Models\User;
use App\UserRole;
use Filament\Auth\Pages\Login;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use PHPUnit\Framework\Attributes\TestWith;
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

    #[TestWith([UserRole::Admin])]
    #[TestWith([UserRole::Publikasi])]
    public function test_accounts_without_mfa_can_sign_in_and_find_setup_in_their_profile(UserRole $role): void
    {
        $user = User::factory()->create(['role' => $role]);

        Livewire::test(Login::class)
            ->fillForm(['email' => $user->email, 'password' => 'password'])
            ->call('authenticate')
            ->assertRedirect('/admin');

        $this->assertAuthenticatedAs($user);
        $this->get('/admin')->assertOk();
        $this->get('/admin/profile')
            ->assertOk()
            ->assertSee(__('filament-panels::auth/multi-factor/app/actions/set-up.label'));
    }

    public function test_accounts_with_mfa_enabled_are_asked_to_verify_at_login(): void
    {
        $user = User::factory()->admin()->create();
        $user->saveAppAuthenticationSecret('JBSWY3DPEHPK3PXP');

        Livewire::test(Login::class)
            ->fillForm(['email' => $user->email, 'password' => 'password'])
            ->call('authenticate')
            ->assertSee(__('filament-panels::auth/pages/login.multi_factor.heading'));

        $this->assertGuest();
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
