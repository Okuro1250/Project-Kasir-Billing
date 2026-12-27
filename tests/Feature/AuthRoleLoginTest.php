<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AuthRoleLoginTest extends TestCase
{
    public function test_admin_login_authenticates_the_admin_account(): void
    {
        $this->createUsersTable();
        $admin = User::factory()->create([
            'name' => 'Admin Kasir',
            'username' => 'admin',
            'email' => 'user@klinik.com',
            'role' => 'admin',
            'is_active' => true,
        ]);
        User::factory()->create([
            'name' => 'Petugas Kasir',
            'username' => 'kasir',
            'email' => 'kasir@klinik.com',
            'role' => 'kasir',
            'is_active' => true,
        ]);

        $response = $this->post(route('login.admin'));

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_kasir_login_authenticates_the_kasir_account(): void
    {
        $this->createUsersTable();
        User::factory()->create([
            'name' => 'Admin Kasir',
            'username' => 'admin',
            'email' => 'user@klinik.com',
            'role' => 'admin',
            'is_active' => true,
        ]);
        $kasir = User::factory()->create([
            'name' => 'Petugas Kasir',
            'username' => 'kasir',
            'email' => 'kasir@klinik.com',
            'role' => 'kasir',
            'is_active' => true,
        ]);

        $response = $this->post(route('login.kasir'));

        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($kasir);
    }

    private function createUsersTable(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('username')->nullable();
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role')->default('kasir');
            $table->string('jabatan')->nullable();
            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestamps();
        });
    }
}
