<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthRoleLoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_kasir_can_login_with_email_and_password(): void
    {
        $kasir = User::factory()->create([
            'email' => 'kasir@klinik.com',
            'username' => 'kasir',
            'password' => 'password',
            'role' => 'kasir',
        ]);

        $response = $this->post(route('login.attempt'), [
            'login' => 'kasir@klinik.com',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('transaksi.index'));
        $this->assertAuthenticatedAs($kasir);
    }

    public function test_database_seeder_creates_the_default_kasir_login(): void
    {
        $this->seed(DatabaseSeeder::class);
        $kasir = User::where('email', 'kasir@klinik.com')->firstOrFail();

        $this->assertSame('kasir', $kasir->role);
        $this->assertTrue(Hash::check('password', $kasir->password));

        $this->post(route('login.attempt'), [
            'login' => 'kasir@klinik.com',
            'password' => 'password',
        ])->assertRedirect(route('transaksi.index'));
        $this->assertAuthenticatedAs($kasir);
    }

    public function test_admin_is_redirected_to_dashboard_after_login(): void
    {
        $admin = User::factory()->create([
            'username' => 'admin',
            'role' => 'admin',
        ]);

        $response = $this->post(route('login.attempt'), [
            'login' => 'admin',
            'password' => 'password',
        ]);

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_inactive_kasir_cannot_login(): void
    {
        User::factory()->create([
            'email' => 'kasir@klinik.com',
            'role' => 'kasir',
            'is_active' => false,
        ]);

        $response = $this->post(route('login.attempt'), [
            'login' => 'kasir@klinik.com',
            'password' => 'password',
        ]);

        $response->assertSessionHasErrors('login');
        $this->assertGuest();
    }
}
