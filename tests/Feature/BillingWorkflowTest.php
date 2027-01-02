<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class BillingWorkflowTest extends TestCase
{
    public function test_cashier_can_collect_cash_calculate_change_and_update_payment_status(): void
    {
        $this->createBillingSchema();
        $migration = require database_path('migrations/2027_01_02_162036_make_detail_transaksi_dokter_id_nullable.php');
        $migration->up();

        $cashier = User::factory()->create([
            'role' => 'kasir',
            'is_active' => true,
        ]);

        DB::table('pasien')->insert([
            'id' => 1,
            'no_rm' => 'RM-001',
            'nama_pasien' => 'Pasien Contoh',
            'status_warga' => 'umum',
        ]);
        DB::table('dokter')->insert([
            'id' => 1,
            'nama_dokter' => 'Dokter Contoh',
            'tarif_konsultasi' => 0,
        ]);
        DB::table('layanan')->insert([
            [
                'id' => 1,
                'nama_layanan' => 'Konsultasi umum',
                'jenis_item' => 'konsultasi',
                'tarif_layanan' => 12000,
                'stok' => null,
                'is_active' => true,
            ],
            [
                'id' => 2,
                'nama_layanan' => 'Tindakan',
                'jenis_item' => 'tindakan',
                'tarif_layanan' => 2000,
                'stok' => null,
                'is_active' => true,
            ],
        ]);
        DB::table('metode_pembayaran')->insert([
            [
                'id' => 'MP-cash',
                'kode' => 'metode-1',
                'nama_metode' => 'Tunai',
                'is_active' => true,
            ],
            [
                'id' => 'MP-transfer',
                'kode' => 'transfer',
                'nama_metode' => 'Transfer',
                'is_active' => true,
            ],
        ]);

        $this->actingAs($cashier)
            ->post(route('transaksi.store'), ['pasien_id' => 1])
            ->assertSessionHasNoErrors();

        $transaksiId = DB::table('transaksi')->value('id');
        $this->post(route('transaksi.item.store', $transaksiId), [
            'layanan_id' => 1,
            'jumlah' => 1,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('detail_transaksi', [
            'transaksi_id' => $transaksiId,
            'layanan_id' => 1,
            'dokter_id' => null,
        ]);

        $this->get(route('transaksi.index', ['selected' => $transaksiId]))
            ->assertOk()
            ->assertSee('Konsultasi umum');

        DB::table('transaksi')->where('id', $transaksiId)->update(['dokter_id' => 1]);
        $this->post(route('transaksi.item.store', $transaksiId), [
            'layanan_id' => 2,
            'jumlah' => 1,
        ])->assertSessionHasNoErrors();
        $this->assertDatabaseHas('detail_transaksi', [
            'transaksi_id' => $transaksiId,
            'layanan_id' => 2,
            'dokter_id' => 1,
        ]);

        $this->post(route('pembayaran.store', $transaksiId), [
            'metode_pembayaran_id' => 'MP-cash',
            'nominal_bayar' => 5000,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('transaksi', [
            'id' => $transaksiId,
            'status_pembayaran' => 'dibayar_sebagian',
            'total_dibayar' => 5000,
            'sisa_tunggakan' => 9000,
        ]);

        $this->from(route('transaksi.index'))
            ->post(route('pembayaran.store', $transaksiId), [
                'metode_pembayaran_id' => 'MP-transfer',
                'nominal_bayar' => 10000,
            ])
            ->assertSessionHas('error');
        $this->assertDatabaseCount('pembayaran', 1);

        $this->post(route('pembayaran.store', $transaksiId), [
            'metode_pembayaran_id' => 'MP-cash',
            'nominal_bayar' => 12000,
        ])->assertSessionHasNoErrors();

        $this->assertDatabaseHas('transaksi', [
            'id' => $transaksiId,
            'status_pembayaran' => 'lunas',
            'total_dibayar' => 14000,
            'sisa_tunggakan' => 0,
        ]);
        $this->assertDatabaseHas('pembayaran', [
            'transaksi_id' => $transaksiId,
            'kembalian' => 3000,
        ]);
    }

    private function createBillingSchema(): void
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
        Schema::create('pasien', function (Blueprint $table): void {
            $table->id();
            $table->string('no_rm');
            $table->string('nama_pasien');
            $table->string('status_warga');
        });
        Schema::create('dokter', function (Blueprint $table): void {
            $table->id();
            $table->string('nama_dokter');
            $table->decimal('tarif_konsultasi', 12, 2)->default(0);
            $table->timestamps();
        });
        Schema::create('layanan', function (Blueprint $table): void {
            $table->id();
            $table->string('nama_layanan');
            $table->string('jenis_item');
            $table->decimal('tarif_layanan', 12, 2);
            $table->unsignedInteger('stok')->nullable();
            $table->boolean('is_active');
            $table->timestamps();
        });
        Schema::create('metode_pembayaran', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->string('kode');
            $table->string('nama_metode');
            $table->boolean('is_active');
        });
        Schema::create('transaksi', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->string('id_transaksi')->unique();
            $table->string('kode_transaksi');
            $table->string('id_rme')->nullable();
            $table->unsignedBigInteger('pasien_id');
            $table->unsignedBigInteger('dokter_id')->nullable();
            $table->unsignedBigInteger('rekam_medis_id')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->string('diskon_id')->nullable();
            $table->decimal('total_bayar', 12, 2)->default(0);
            $table->decimal('total_pendapatan', 12, 2)->default(0);
            $table->dateTime('tanggal_transaksi')->nullable();
            $table->decimal('subtotal_biaya', 12, 2)->default(0);
            $table->decimal('nominal_diskon', 12, 2)->default(0);
            $table->decimal('total_biaya', 12, 2)->default(0);
            $table->decimal('total_diskon', 12, 2)->default(0);
            $table->decimal('total_akhir', 12, 2)->default(0);
            $table->decimal('total_dibayar', 12, 2)->default(0);
            $table->decimal('sisa_tunggakan', 12, 2)->default(0);
            $table->string('status_pembayaran', 30);
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
        Schema::create('detail_transaksi', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->string('id_detail_transaksi')->unique();
            $table->string('transaksi_id');
            $table->unsignedBigInteger('dokter_id');
            $table->unsignedBigInteger('layanan_id')->nullable();
            $table->string('nama_item');
            $table->string('jenis_item');
            $table->unsignedInteger('jumlah');
            $table->decimal('harga_satuan', 12, 2);
            $table->decimal('subtotal', 12, 2);
            $table->boolean('kena_diskon')->default(true);
            $table->timestamps();
        });
        Schema::create('pembayaran', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->string('id_pembayaran')->unique();
            $table->string('transaksi_id');
            $table->string('metode_pembayaran_id');
            $table->string('id_metode')->nullable();
            $table->string('kode_pembayaran')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->decimal('nominal_pembayaran', 12, 2)->default(0);
            $table->dateTime('tanggal_pembayaran');
            $table->decimal('nominal_bayar', 12, 2)->default(0);
            $table->decimal('nominal_diterapkan', 12, 2)->default(0);
            $table->decimal('kembalian', 12, 2)->default(0);
            $table->string('referensi_non_tunai')->nullable();
            $table->string('status_pembayaran', 30);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
        Schema::create('diskon', function (Blueprint $table): void {
            $table->string('id')->primary();
            $table->string('status_diskon');
            $table->string('nama_diskon');
        });
        Schema::create('surat_keterangan_sehat', function (Blueprint $table): void {
            $table->id();
            $table->string('transaksi_id');
        });
    }
}
