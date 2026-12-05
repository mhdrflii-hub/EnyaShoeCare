<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_administrator_can_log_in_with_a_hashed_password(): void
    {
        $administrator = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => Hash::make('A-strong-password-123'),
            'is_admin' => true,
        ]);

        $response = $this->post(route('admin.login.store'), [
            'email' => 'ADMIN@example.test',
            'password' => 'A-strong-password-123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $response->assertSessionHas('administrator_id', $administrator->id);
        $this->assertNotSame('A-strong-password-123', $administrator->fresh()->password);
    }

    public function test_invalid_credentials_and_non_administrator_accounts_are_rejected(): void
    {
        User::factory()->create([
            'email' => 'staff@example.test',
            'password' => Hash::make('A-strong-password-123'),
            'is_admin' => false,
        ]);

        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'email' => 'staff@example.test',
                'password' => 'A-strong-password-123',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors(['email' => 'Email atau password tidak sesuai.']);
    }

    public function test_guest_is_redirected_from_every_administrator_module_and_report(): void
    {
        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.services.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.articles.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.company-profiles.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.galleries.index'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.reports.services'))->assertRedirect(route('admin.login'));
        $this->get(route('admin.reports.services.download'))->assertRedirect(route('admin.login'));
        $this->post(route('admin.services.store'), [])->assertRedirect(route('admin.login'));
        $this->post(route('admin.articles.store'), [])->assertRedirect(route('admin.login'));
        $this->post(route('admin.galleries.store'), [])->assertRedirect(route('admin.login'));
    }

    public function test_guest_visiting_admin_root_is_redirected_to_login(): void
    {
        $this->get(route('admin'))->assertRedirect(route('admin.login'));
    }

    public function test_administrator_visiting_admin_root_is_redirected_to_dashboard(): void
    {
        $administrator = User::factory()->create(['is_admin' => true]);
        $this->withSession(['administrator_id' => $administrator->id]);

        $this->get(route('admin'))->assertRedirect(route('admin.dashboard'));
    }

    public function test_non_administrator_session_cannot_open_admin_dashboard(): void
    {
        $staff = User::factory()->create(['is_admin' => false]);
        $this->withSession(['administrator_id' => $staff->id]);

        $this->get(route('admin.dashboard'))->assertRedirect(route('admin.login'));
    }

    public function test_administrator_logout_invalidates_the_session(): void
    {
        $administrator = User::factory()->create(['is_admin' => true]);
        $this->withSession(['administrator_id' => $administrator->id]);

        $this->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'))
            ->assertSessionMissing('administrator_id');
    }

    public function test_login_attempts_are_limited_after_five_invalid_passwords(): void
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $this->post(route('admin.login.store'), [
                'email' => 'unknown@example.test',
                'password' => 'invalid-password',
            ])->assertSessionHasErrors('email');
        }

        $response = $this->post(route('admin.login.store'), [
            'email' => 'unknown@example.test',
            'password' => 'invalid-password',
        ]);

        $response->assertSessionHasErrors('email');
        $this->assertStringStartsWith(
            'Terlalu banyak percobaan.',
            session('errors')->getBag('default')->first('email'),
        );
    }
}
