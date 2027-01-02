<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class CashierNavigationTest extends TestCase
{
    #[DataProvider('kasirPages')]
    public function test_kasir_can_open_each_operational_page(string $routeName, string $title): void
    {
        $this->createUsersTable();
        if ($routeName === 'dashboard') {
            $this->createPaymentsTable();
        }
        if (in_array($routeName, ['tagihan.index', 'transaksi.index'], true)) {
            $this->createBillingPageTables();
        }
        if ($routeName === 'rekam-medis.index') {
            $this->createRekamMedisPageTables();
        }
        if ($routeName === 'pasien.index') {
            $this->createPasienPageTables();
        }
        if ($routeName === 'metode-pembayaran.index') {
            $this->createMetodePembayaranPageTables();
        }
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
        if ($routeName === 'dashboard') {
            $this->createPaymentsTable();
        }
        if (in_array($routeName, ['tagihan.index', 'transaksi.index'], true)) {
            $this->createBillingPageTables();
        }
        if ($routeName === 'rekam-medis.index') {
            $this->createRekamMedisPageTables();
        }
        if ($routeName === 'metode-pembayaran.index') {
            $this->createMetodePembayaranPageTables();
        }
        if ($routeName === 'tarif-layanan.index') {
            $this->createLayananPageTables();
        }
        if ($routeName === 'riwayat-transaksi.index') {
            $this->createBillingPageTables();
        }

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

    #[DataProvider('dashboardFilters')]
    public function test_dashboard_accepts_each_payment_period_filter(string $filter): void
    {
        $this->createUsersTable();
        $this->createPaymentsTable();
        $kasir = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
        ]);

        $response = $this->actingAs($kasir)->get(route('dashboard', ['filter' => $filter]));

        $response->assertOk();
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
        $this->createPaymentsTable();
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
        $this->createPaymentsTable();
        $admin = User::factory()->create([
            'role' => 'admin',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('dashboard'));

        $response->assertOk();
        $response->assertSee('ADMINISTRASI KASIR');
        $response->assertSee('Tarif Layanan');
        $response->assertSee('Metode Pembayaran');
        $response->assertDontSee('OPERASIONAL KASIR');
        $response->assertDontSee('Tagihan Pasien');
    }

    public function test_kasir_can_view_incoming_rme_with_its_patient(): void
    {
        $this->createUsersTable();
        $this->createRekamMedisPageTables();
        $kasir = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
        ]);

        DB::table('pasien')->insert([
            'id' => 1,
            'no_rm' => 'RM-001',
            'nim_ktm' => null,
            'nama_pasien' => 'Pasien Contoh',
        ]);
        DB::table('rekam_medis')->insert([
            'id' => 1,
            'no_kunjungan' => 'KJ-TEST-001',
            'pasien_id' => 1,
            'user_id' => $kasir->id,
            'tanggal_periksa' => now(),
            'poli_tujuan' => 'Umum',
            'keluhan' => 'Demam',
            'hasil_pemeriksaan' => 'Pemeriksaan awal',
        ]);

        $response = $this->actingAs($kasir)->get(route('rekam-medis.index'));

        $response->assertOk();
        $response->assertSee('KJ-TEST-001');
        $response->assertSee('Pasien Contoh');
        $response->assertSee('Lihat RME');
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function kasirPages(): array
    {
        return [
            'dashboard' => ['dashboard', 'Dashboard'],
            'rekam medis' => ['rekam-medis.index', 'Rekam Medis'],
            'data pasien' => ['pasien.index', 'Data Pasien'],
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
            'metode pembayaran' => ['metode-pembayaran.index', 'Metode Pembayaran'],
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
            'kasir cannot manage payment methods' => ['kasir', 'metode-pembayaran.index'],
            'clinical staff cannot access dashboard' => ['petugas_klinik', 'dashboard'],
        ];
    }

    /**
     * @return array<string, array{string}>
     */
    public static function dashboardFilters(): array
    {
        return [
            'year' => ['tahun_ini'],
            'month' => ['bulan_ini'],
            'day' => ['hari_ini'],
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

    private function createPaymentsTable(): void
    {
        Schema::create('pembayaran', function (Blueprint $table): void {
            $table->id();
            $table->dateTime('tanggal_pembayaran');
            $table->decimal('nominal_pembayaran', 12, 2)->default(0);
            $table->string('status_pembayaran', 30);
        });
    }

    private function createBillingPageTables(): void
    {
        Schema::create('transaksi', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->string('status_pembayaran', 30);
            $table->dateTime('tanggal_transaksi')->nullable();
            $table->decimal('sisa_tunggakan', 12, 2)->default(0);
        });
        Schema::create('pasien', function (Blueprint $table): void {
            $table->id();
            $table->string('nama_pasien');
            $table->string('no_rm');
            $table->string('nim_ktm')->nullable();
        });
        Schema::create('layanan', function (Blueprint $table): void {
            $table->id();
            $table->boolean('is_active');
            $table->string('jenis_item');
            $table->string('nama_layanan');
        });
        Schema::create('diskon', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->string('status_diskon');
            $table->string('nama_diskon');
        });
        Schema::create('metode_pembayaran', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->boolean('is_active');
        });
    }

    private function createRekamMedisPageTables(): void
    {
        Schema::create('pasien', function (Blueprint $table): void {
            $table->id();
            $table->string('no_rm');
            $table->string('nim_ktm')->nullable();
            $table->string('nama_pasien');
        });
        Schema::create('rekam_medis', function (Blueprint $table): void {
            $table->id();
            $table->string('no_kunjungan');
            $table->unsignedBigInteger('pasien_id');
            $table->unsignedBigInteger('user_id')->nullable();
            $table->dateTime('tanggal_periksa')->nullable();
            $table->string('poli_tujuan');
            $table->text('keluhan')->nullable();
            $table->string('hasil_pemeriksaan')->nullable();
            $table->timestamps();
        });
        Schema::create('transaksi', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->unsignedBigInteger('rekam_medis_id')->nullable();
        });
    }

    private function createMetodePembayaranPageTables(): void
    {
        Schema::create('metode_pembayaran', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->string('kode');
            $table->string('nama_metode');
            $table->string('icon')->nullable();
            $table->text('keterangan')->nullable();
            $table->boolean('is_active');
        });
        Schema::create('pembayaran', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->string('metode_pembayaran_id');
        });
    }

    private function createPasienPageTables(): void
    {
        Schema::create('pasien', function (Blueprint $table): void {
            $table->id();
            $table->string('no_rm');
            $table->string('nim_ktm')->nullable();
            $table->string('nama_pasien');
            $table->string('no_telepon')->nullable();
            $table->string('status_warga');
            $table->string('poli_tujuan');
        });
    }

    private function createLayananPageTables(): void
    {
        Schema::create('layanan', function (Blueprint $table): void {
            $table->id();
            $table->string('kode_layanan');
            $table->string('nama_layanan');
            $table->string('jenis_item');
            $table->decimal('tarif_layanan', 12, 2);
            $table->unsignedInteger('stok')->nullable();
            $table->boolean('is_active');
        });
        Schema::create('obat_logs', function (Blueprint $table): void {
            $table->id();
            $table->dateTime('tanggal');
        });
    }
}
