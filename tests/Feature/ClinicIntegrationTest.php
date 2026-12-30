<?php

namespace Tests\Feature;

use App\Models\Antrian;
use App\Models\AntrianResep;
use App\Models\DetailTransaksi;
use App\Models\DokumenTerbit;
use App\Models\Layanan;
use App\Models\MasterStatusAntrian;
use App\Models\MetodePembayaran;
use App\Models\Pasien;
use App\Models\RekamMedis;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ClinicIntegrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_migrations_create_shared_clinic_tables_and_queue_statuses(): void
    {
        $this->assertTrue(Schema::hasTable('pasien'));
        $this->assertTrue(Schema::hasTable('rekam_medis'));
        $this->assertTrue(Schema::hasTable('layanan'));
        $this->assertTrue(Schema::hasTable('antrian'));
        $this->assertTrue(Schema::hasTable('riwayat_transisi_status'));
        $this->assertTrue(Schema::hasTable('antrian_resep'));
        $this->assertTrue(Schema::hasTable('pembayaran_antrian'));
        $this->assertTrue(Schema::hasTable('pembayaran_rme'));

        $this->assertDatabaseCount('master_status_antrian', 5);
        $this->assertDatabaseHas('master_status_antrian', ['kode' => 'menunggu', 'urutan' => 1]);
    }

    public function test_staff_can_create_queue_and_status_changes_are_recorded(): void
    {
        $staff = User::factory()->create(['role' => 'petugas_klinik']);
        $pasien = $this->createPasien();

        $response = $this->actingAs($staff)->post(route('antrian.store'), [
            'pasien_id' => $pasien->id,
            'poli_tujuan' => 'Umum',
        ]);

        $response->assertRedirect(route('antrian.index'));
        $this->assertDatabaseHas('antrian', [
            'pasien_id' => $pasien->id,
            'sumber' => 'pendaftaran',
        ]);

        $antrian = Antrian::where('pasien_id', $pasien->id)->firstOrFail();
        $menunggu = MasterStatusAntrian::where('kode', 'menunggu')->firstOrFail();
        $dipanggil = MasterStatusAntrian::where('kode', 'dipanggil')->firstOrFail();
        $this->assertDatabaseHas('riwayat_transisi_status', [
            'antrian_id' => $antrian->id,
            'status_sebelum_id' => null,
            'status_sesudah_id' => $menunggu->id,
        ]);

        $this->patch(route('antrian.status', $antrian), ['status_id' => $dipanggil->id])
            ->assertRedirect();
        $this->assertDatabaseHas('riwayat_transisi_status', [
            'antrian_id' => $antrian->id,
            'status_sebelum_id' => $menunggu->id,
            'status_sesudah_id' => $dipanggil->id,
        ]);

        $this->patch(route('antrian.status', $antrian), ['status_id' => $menunggu->id])
            ->assertSessionHas('error');
        $this->assertDatabaseCount('riwayat_transisi_status', 2);
    }

    public function test_rme_visit_creates_queue_and_billing_transaction_in_one_database(): void
    {
        $staff = User::factory()->create(['role' => 'petugas_klinik']);
        $pasien = $this->createPasien();

        $response = $this->actingAs($staff)->post(route('rekam-medis.store'), [
            'pasien_id' => $pasien->id,
            'poli_tujuan' => 'Umum',
            'hasil_pemeriksaan' => 'Sehat',
            'buat_tagihan' => '1',
        ]);

        $response->assertRedirect();
        $kunjungan = RekamMedis::where('pasien_id', $pasien->id)->firstOrFail();
        $this->assertDatabaseHas('antrian', [
            'pasien_id' => $pasien->id,
            'rekam_medis_id' => $kunjungan->id,
            'sumber' => 'rme',
        ]);
        $this->assertDatabaseHas('transaksi', [
            'pasien_id' => $pasien->id,
            'rekam_medis_id' => $kunjungan->id,
            'status_pembayaran' => 'belum_dibayar',
        ]);
    }

    public function test_cashier_payment_is_linked_to_queue_and_medical_record(): void
    {
        $kasir = User::factory()->create(['role' => 'kasir']);
        $pasien = $this->createPasien();
        $kunjungan = $this->createKunjungan($pasien, $kasir);
        $antrian = Antrian::createForPatient($pasien, 'Umum', $kunjungan, $kasir, 'rme');
        $layanan = Layanan::create([
            'kode_layanan' => 'KONS-1',
            'nama_layanan' => 'Konsultasi',
            'jenis_item' => 'konsultasi',
            'tarif_layanan' => 100000,
            'is_active' => true,
        ]);
        $transaksi = Transaksi::create([
            'kode_transaksi' => 'TRX-TEST-1',
            'pasien_id' => $pasien->id,
            'rekam_medis_id' => $kunjungan->id,
            'antrian_id' => $antrian->id,
            'user_id' => $kasir->id,
            'tanggal_transaksi' => now(),
            'status_pembayaran' => 'belum_dibayar',
        ]);
        DetailTransaksi::create([
            'transaksi_id' => $transaksi->id,
            'layanan_id' => $layanan->id,
            'nama_item' => $layanan->nama_layanan,
            'jenis_item' => $layanan->jenis_item,
            'jumlah' => 1,
            'harga_satuan' => 100000,
            'subtotal' => 100000,
            'kena_diskon' => true,
        ]);
        $transaksi->hitungUlangTotal();
        $metode = MetodePembayaran::create([
            'kode' => 'tunai',
            'nama_metode' => 'Tunai',
            'is_active' => true,
        ]);

        $response = $this->actingAs($kasir)->post(route('pembayaran.store', $transaksi), [
            'metode_pembayaran_id' => $metode->id,
            'nominal_bayar' => 100000,
        ]);

        $response->assertRedirect(route('transaksi.index', ['selected' => $transaksi->id, 'semua' => 1]));
        $this->assertDatabaseHas('pembayaran_antrian', [
            'antrian_id' => $antrian->id,
            'transaksi_id' => $transaksi->id,
            'nominal_terkait' => 100000,
        ]);
        $this->assertDatabaseHas('pembayaran_rme', [
            'rekam_medis_id' => $kunjungan->id,
            'transaksi_id' => $transaksi->id,
            'nominal_terkait' => 100000,
        ]);
    }

    public function test_completed_prescription_reduces_shared_stock_once_and_keeps_history(): void
    {
        $staff = User::factory()->create(['role' => 'petugas_klinik']);
        $pasien = $this->createPasien();
        $kunjungan = $this->createKunjungan($pasien, $staff);
        $obat = Layanan::create([
            'kode_layanan' => 'OBAT-1',
            'nama_layanan' => 'Obat Uji',
            'jenis_item' => 'obat',
            'tarif_layanan' => 1000,
            'stok' => 8,
            'is_active' => true,
        ]);

        $response = $this->actingAs($staff)->post(route('antrian.resep.store'), [
            'rekam_medis_id' => $kunjungan->id,
            'items' => [
                [
                    'layanan_id' => $obat->id,
                    'dosis' => '1 tablet',
                    'jumlah' => 3,
                ],
            ],
        ]);

        $response->assertRedirect(route('antrian.resep'));
        $antrianResep = AntrianResep::firstOrFail();
        $this->assertSame(8, $obat->fresh()->stok);

        $dipanggil = MasterStatusAntrian::where('kode', 'dipanggil')->firstOrFail();
        $selesai = MasterStatusAntrian::where('kode', 'selesai')->firstOrFail();
        $this->patch(route('antrian.resep.status', $antrianResep), ['status_id' => $dipanggil->id])
            ->assertRedirect();
        $this->patch(route('antrian.resep.status', $antrianResep), ['status_id' => $selesai->id])
            ->assertRedirect();

        $this->assertSame(5, $obat->fresh()->stok);
        $this->assertDatabaseHas('obat_logs', [
            'layanan_id' => $obat->id,
            'tipe' => 'keluar',
            'jumlah' => 3,
            'stok_sesudah' => 5,
        ]);
        $this->assertDatabaseCount('riwayat_antrian_resep', 3);

        $this->patch(route('antrian.resep.status', $antrianResep), ['status_id' => $selesai->id])
            ->assertSessionHasErrors('status_id');
        $this->assertSame(5, $obat->fresh()->stok);
        $this->assertDatabaseCount('riwayat_antrian_resep', 3);
    }

    public function test_staff_can_issue_and_print_clinical_document_for_its_patient(): void
    {
        $staff = User::factory()->create(['role' => 'petugas_klinik']);
        $pasien = $this->createPasien();
        $kunjungan = $this->createKunjungan($pasien, $staff);

        $response = $this->actingAs($staff)->post(route('dokumen-klinis.store'), [
            'jenis_dokumen' => 'surat_rujukan',
            'pasien_id' => $pasien->id,
            'rekam_medis_id' => $kunjungan->id,
            'tanggal_terbit' => today()->toDateString(),
            'tujuan_rujukan' => 'Rumah Sakit Umum',
            'diagnosis' => 'Pemeriksaan lanjutan',
        ]);

        $response->assertRedirect(route('dokumen-klinis.index'));
        $dokumen = DokumenTerbit::firstOrFail();
        $this->assertDatabaseHas('dokumen_terbit', [
            'id' => $dokumen->id,
            'pasien_id' => $pasien->id,
            'rekam_medis_id' => $kunjungan->id,
        ]);

        $this->get(route('dokumen-klinis.cetak', $dokumen))
            ->assertOk()
            ->assertSee('window.print()', false)
            ->assertSee('Rumah Sakit Umum');
    }

    public function test_clinical_document_cannot_reference_another_patients_visit(): void
    {
        $staff = User::factory()->create(['role' => 'petugas_klinik']);
        $pasien = $this->createPasien();
        $pasienLain = $this->createPasien('RM-2026-00002');
        $kunjungan = $this->createKunjungan($pasienLain, $staff);

        $response = $this->actingAs($staff)->post(route('dokumen-klinis.store'), [
            'jenis_dokumen' => 'resume_medis',
            'pasien_id' => $pasien->id,
            'rekam_medis_id' => $kunjungan->id,
            'tanggal_terbit' => today()->toDateString(),
        ]);

        $response->assertSessionHasErrors('rekam_medis_id');
        $this->assertDatabaseCount('dokumen_terbit', 0);
    }

    private function createPasien(string $noRm = 'RM-2026-00001'): Pasien
    {
        return Pasien::create([
            'no_rm' => $noRm,
            'nama_pasien' => 'Pasien Uji '.$noRm,
            'jenis_kelamin' => 'Perempuan',
            'status_warga' => 'umum',
            'poli_tujuan' => 'Umum',
        ]);
    }

    private function createKunjungan(Pasien $pasien, User $petugas): RekamMedis
    {
        return RekamMedis::create([
            'no_kunjungan' => 'KJ-TEST-'.$pasien->id,
            'pasien_id' => $pasien->id,
            'user_id' => $petugas->id,
            'tanggal_periksa' => now(),
            'poli_tujuan' => 'Umum',
            'hasil_pemeriksaan' => 'Sehat',
        ]);
    }
}
