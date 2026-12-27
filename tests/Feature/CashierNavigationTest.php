<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CashierNavigationTest extends TestCase
{
    #[DataProvider('kasirPages')]
    public function test_kasir_can_open_each_operational_page(string $routeName, string $title): void
    {
        $this->createUsersTable();
        $kasir = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
        ]);

        $response = $this->actingAs($kasir)->get(route($routeName));

        $response->assertOk();
        $response->assertSee($title);
        $response->assertSee('class="active"', false);
    }

    #[DataProvider('adminPages')]
    public function test_admin_can_open_each_administration_page(string $routeName, string $title): void
    {
        $this->createUsersTable();
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route($routeName));

        $response->assertOk();
        $response->assertSee($title);
        $response->assertSee('class="active"', false);
    }

    public function test_guest_is_redirected_to_login_from_dashboard(): void
    {
        $this->get(route('dashboard'))->assertRedirect(route('login'));
    }

    #[DataProvider('restrictedPages')]
    public function test_user_is_forbidden_from_a_page_outside_its_role(string $role, string $routeName): void
    {
        $this->createUsersTable();
        $user = User::factory()->create([
            'role' => $role,
            'is_active' => true,
        ]);

        $this->actingAs($user)->get(route($routeName))->assertForbidden();
    }

    public function test_kasir_sidebar_only_shows_kasir_navigation(): void
    {
        $this->createUsersTable();
        $kasir = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
        ]);

        $response = $this->actingAs($kasir)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('OPERASIONAL KASIR');
        $response->assertSee('Tagihan Pasien');
        $response->assertDontSee('ADMINISTRASI KASIR');
        $response->assertDontSee('Tarif Layanan');
    }

    public function test_admin_sidebar_only_shows_admin_navigation(): void
    {
        $this->createUsersTable();
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('ADMINISTRASI KASIR');
        $response->assertSee('Tarif Layanan');
        $response->assertDontSee('OPERASIONAL KASIR');
        $response->assertDontSee('Tagihan Pasien');
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function kasirPages(): array
    {
        return [
            'dashboard' => ['dashboard', 'Dashboard'],
            'rekam medis' => ['rekam-medis.index', 'Rekam Medis'],
            'tagihan pasien' => ['tagihan.index', 'Tagihan Pasien'],
            'transaksi' => ['transaksi.index', 'Transaksi'],
            'bukti pembayaran' => ['bukti-pembayaran.index', 'Bukti Pembayaran'],
            'dokumen klinis' => ['dokumen-klinis.index', 'Dokumen Klinis'],
        ];
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function adminPages(): array
    {
        return [
            'dashboard' => ['dashboard', 'Dashboard'],
            'riwayat transaksi' => ['riwayat-transaksi.index', 'Riwayat Transaksi'],
            'tarif layanan' => ['tarif-layanan.index', 'Tarif Layanan'],
            'diskon' => ['diskon.index', 'Diskon'],
        ];
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function restrictedPages(): array
    {
        return [
            'admin cannot access cashier page' => ['admin', 'tagihan.index'],
            'kasir cannot access admin page' => ['kasir', 'diskon.index'],
            'clinical staff cannot access dashboard' => ['petugas_klinik', 'dashboard'],
        ];
    }

    private function createUsersTable(): void
    {
        Schema::create('users', function (Blueprint $table): void {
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
