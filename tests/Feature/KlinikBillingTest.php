<?php

namespace Tests\Feature;

use App\Models\Diskon;
use App\Models\Layanan;
use App\Models\MetodePembayaran;
use App\Models\Pasien;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KlinikBillingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guest_redirected_to_login(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/transaksi')->assertRedirect('/login');
    }

    public function test_kasir_tidak_bisa_akses_master_layanan(): void
    {
        $kasir = User::where('username', 'nadia')->firstOrFail();

        $this->actingAs($kasir)->get('/layanan')->assertStatus(403);
        $this->actingAs($kasir)->get('/transaksi')->assertOk();
    }

    public function test_mahasiswa_unisa_diskon_100_kecuali_sks(): void
    {
        $kasir = User::where('username', 'nadia')->firstOrFail();
        $pasien = Pasien::where('status_warga', 'mahasiswa_unisa')->firstOrFail();
        $konsul = Layanan::where('kode_layanan', 'LYN-001')->firstOrFail(); // 35000
        $sks = Layanan::where('kode_layanan', 'SKS-001')->firstOrFail();    // 25000
        $tunai = MetodePembayaran::where('kode', 'tunai')->firstOrFail();

        $this->actingAs($kasir)->post('/transaksi', ['pasien_id' => $pasien->id]);
        $trx = Transaksi::latest('id')->firstOrFail();

        $this->actingAs($kasir)->post("/transaksi/{$trx->id}/item", [
            'layanan_id' => $konsul->id, 'jumlah' => 1,
        ]);
        $this->actingAs($kasir)->post("/transaksi/{$trx->id}/item", [
            'layanan_id' => $sks->id, 'jumlah' => 1,
        ]);

        $trx->refresh();
        $this->assertEquals(60000.0, (float) $trx->subtotal_biaya);
        $this->assertEquals(35000.0, (float) $trx->nominal_diskon);
        $this->assertEquals(25000.0, (float) $trx->total_biaya);

        // Bayar 50.000 tunai -> kembalian 25.000, status lunas
        $this->actingAs($kasir)->post("/transaksi/{$trx->id}/bayar", [
            'metode_pembayaran_id' => $tunai->id,
            'nominal_bayar' => 50000,
        ]);

        $trx->refresh();
        $this->assertEquals('lunas', $trx->status_pembayaran);
        $this->assertEquals(0.0, (float) $trx->sisa_tunggakan);
    }

    public function test_pembayaran_sebagian_mencatat_tunggakan(): void
    {
        $admin = User::where('username', 'admin')->firstOrFail();
        $umum = Pasien::where('status_warga', 'umum')->firstOrFail();
        $tindakan = Layanan::where('kode_layanan', 'TND-003')->firstOrFail(); // 65000
        $tunai = MetodePembayaran::where('kode', 'tunai')->firstOrFail();

        $this->actingAs($admin)->post('/transaksi', ['pasien_id' => $umum->id]);
        $trx = Transaksi::latest('id')->firstOrFail();

        $this->actingAs($admin)->post("/transaksi/{$trx->id}/item", [
            'layanan_id' => $tindakan->id, 'jumlah' => 1,
        ]);
        $this->actingAs($admin)->post("/transaksi/{$trx->id}/bayar", [
            'metode_pembayaran_id' => $tunai->id,
            'nominal_bayar' => 25000,
        ]);

        $trx->refresh();
        $this->assertEquals('dibayar_sebagian', $trx->status_pembayaran);
        $this->assertEquals(40000.0, (float) $trx->sisa_tunggakan);
    }
}
