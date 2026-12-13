<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminAuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_login_page_is_available_to_guests(): void
    {
        $this->get(route('admin.login'))
            ->assertOk()
            ->assertSee('Login Admin')
            ->assertSee('Username atau email');
    }

    public function test_admin_account_can_be_created_with_the_console_command(): void
    {
        $this->artisan('admin:create')
            ->expectsQuestion('Admin name', 'Site Admin')
            ->expectsQuestion('Admin username', 'siteadmin')
            ->expectsQuestion('Admin email', 'admin@example.test')
            ->expectsQuestion('Password (minimum 8 characters)', 'strong-password-123')
            ->expectsQuestion('Confirm password', 'strong-password-123')
            ->expectsOutputToContain('Admin account created.')
            ->assertExitCode(0);

        $admin = User::where('username', 'siteadmin')->firstOrFail();

        $this->assertTrue($admin->is_admin);
        $this->assertTrue(Hash::check('strong-password-123', $admin->password));
    }

    public function test_admin_can_log_in_with_username_and_access_instructor_records(): void
    {
        $admin = User::factory()->create([
            'username' => 'siteadmin',
            'password' => Hash::make('a-strong-password'),
            'is_admin' => true,
        ]);

        $this->post(route('admin.login.store'), [
            'login' => 'siteadmin',
            'password' => 'a-strong-password',
        ])->assertRedirect(route('instruktur.index'));

        $this->assertAuthenticatedAs($admin);
        $this->get(route('instruktur.index'))->assertOk();
    }

    public function test_admin_can_log_in_with_email(): void
    {
        $admin = User::factory()->create([
            'email' => 'admin@example.test',
            'password' => Hash::make('a-strong-password'),
            'is_admin' => true,
        ]);

        $this->post(route('admin.login.store'), [
            'login' => 'admin@example.test',
            'password' => 'a-strong-password',
        ])->assertRedirect(route('instruktur.index'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_invalid_credentials_are_rejected(): void
    {
        $this->from(route('admin.login'))
            ->post(route('admin.login.store'), [
                'login' => 'unknown',
                'password' => 'wrong-password',
            ])
            ->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_non_admin_cannot_log_in_or_access_admin_routes(): void
    {
        $user = User::factory()->create([
            'username' => 'regularuser',
            'password' => Hash::make('a-strong-password'),
            'is_admin' => false,
        ]);

        $this->actingAs($user)
            ->get(route('instruktur.index'))
            ->assertForbidden();

        $this->post(route('instruktur.store'), [
            'nama' => 'Nama Terlarang',
            'nomor_lisensi' => 'DENIED-001',
            'cabang_olahraga' => 'Renang',
        ])->assertForbidden();

        $this->assertDatabaseMissing('instruktur', ['nomor_lisensi' => 'DENIED-001']);

        $this->post(route('admin.login.store'), [
            'login' => 'regularuser',
            'password' => 'a-strong-password',
        ])->assertRedirect(route('admin.login'))
            ->assertSessionHasErrors('login');

        $this->assertGuest();
    }

    public function test_guests_are_redirected_before_changing_records(): void
    {
        $this->post(route('instruktur.store'), [
            'nama' => 'Nama Test',
            'nomor_lisensi' => 'TEST-001',
            'cabang_olahraga' => 'Renang',
        ])->assertRedirect(route('admin.login'));

        $this->assertDatabaseMissing('instruktur', ['nomor_lisensi' => 'TEST-001']);
    }

    public function test_admin_can_log_out(): void
    {
        $admin = User::factory()->create(['is_admin' => true]);

        $this->actingAs($admin)
            ->post(route('admin.logout'))
            ->assertRedirect(route('admin.login'));

        $this->assertGuest();
        $this->get(route('instruktur.index'))->assertRedirect(route('admin.login'));
    }
}
