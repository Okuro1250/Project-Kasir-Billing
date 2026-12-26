<?php

namespace Database\Seeders;

use App\Models\DetailTransaksi;
use App\Models\Diskon;
use App\Models\Layanan;
use App\Models\MetodePembayaran;
use App\Models\ObatLog;
use App\Models\Pasien;
use App\Models\Pembayaran;
use App\Models\RekamMedis;
use App\Models\SuratKeteranganSehat;
use App\Models\Transaksi;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Akun Pengguna (RBAC FR-01)
        $admin = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'name' => 'Admin DSM UNISA',
                'email' => 'admin@unisa.ac.id',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'jabatan' => 'Admin Sistem Kasir DSM',
                'is_active' => true,
            ]
        );

        $kasir = User::updateOrCreate(
            ['username' => 'nadia'],
            [
                'name' => 'Nadia Rahma',
                'email' => 'kasir@unisa.ac.id',
                'password' => Hash::make('password'),
                'role' => 'kasir',
                'jabatan' => 'Petugas Kasir',
                'is_active' => true,
            ]
        );

        $dokter = User::updateOrCreate(
            ['username' => 'melisa'],
            [
                'name' => 'dr. Melisa',
                'email' => 'dokter@unisa.ac.id',
                'password' => Hash::make('password'),
                'role' => 'petugas_klinik',
                'jabatan' => 'Dokter / Pengelola Klinik DSM',
                'is_active' => true,
            ]
        );

        // 2. Metode Pembayaran
        $tunai = MetodePembayaran::updateOrCreate(
            ['kode' => 'tunai'],
            ['nama_metode' => 'Tunai', 'icon' => 'bi-cash-stack', 'keterangan' => 'Pembayaran uang tunai (utama)']
        );
        $kartu = MetodePembayaran::updateOrCreate(
            ['kode' => 'kartu'],
            ['nama_metode' => 'Kartu', 'icon' => 'bi-credit-card', 'keterangan' => 'Debit / Kartu EDC']
        );
        $qris = MetodePembayaran::updateOrCreate(
            ['kode' => 'qris'],
            ['nama_metode' => 'QRIS', 'icon' => 'bi-qr-code', 'keterangan' => 'QRIS Dinamis / Statis Klinik']
        );
        $klaimDsm = MetodePembayaran::updateOrCreate(
            ['kode' => 'klaim_dsm'],
            ['nama_metode' => 'Klaim DSM', 'icon' => 'bi-shield-check', 'keterangan' => 'Ditanggung penuh oleh DSM UNISA (Rp 0)']
        );

        // 3. Master Diskon (Aturan bisnis DSM vs SKS)
        $diskonMhs = Diskon::updateOrCreate(
            ['nama_diskon' => 'Tanggungan DSM Mahasiswa UNISA (100%)'],
            [
                'kategori_diskon' => 'persen',
                'nilai_diskon' => 100,
                'target_warga' => 'mahasiswa_unisa',
                'berlaku_untuk_sks' => false,
                'status_diskon' => 'aktif',
                'keterangan' => 'Layanan & obat gratis (Rp 0) untuk pemegang KTM UNISA. Biaya SKS tetap bayar.',
            ]
        );

        Diskon::updateOrCreate(
            ['nama_diskon' => 'Tanggungan DSM Sivitas Akademika (100%)'],
            [
                'kategori_diskon' => 'persen',
                'nilai_diskon' => 100,
                'target_warga' => 'sivitas_unisa',
                'berlaku_untuk_sks' => false,
                'status_diskon' => 'aktif',
                'keterangan' => 'Layanan & obat ditanggung DSM untuk dosen/tendik UNISA. SKS tetap bayar.',
            ]
        );

        Diskon::updateOrCreate(
            ['nama_diskon' => 'Potongan Khusus DSM 20%'],
            [
                'kategori_diskon' => 'persen',
                'nilai_diskon' => 20,
                'target_warga' => 'umum',
                'berlaku_untuk_sks' => false,
                'status_diskon' => 'aktif',
                'keterangan' => 'Potongan kebijakan khusus DSM untuk kondisi tertentu.',
            ]
        );

        // 4. Master Layanan, Tindakan, Obat & SKS
        $layananData = [
            ['LYN-001', 'Konsultasi Dokter Umum', 'konsultasi', 'Pemeriksaan dan konsultasi dokter umum', 35000, 'Kali', null],
            ['LYN-002', 'Konsultasi Dokter Gigi Ringan', 'konsultasi', 'Pemeriksaan kesehatan gigi dasar', 50000, 'Kali', null],
            ['TND-001', 'Pemeriksaan Tekanan Darah & TTV', 'tindakan', 'Cek tensi, suhu tubuh, dan nadi', 15000, 'Kali', null],
            ['TND-002', 'Perawatan Luka Ringan', 'tindakan', 'Pembersihan & perban luka ringan', 35000, 'Kali', null],
            ['TND-003', 'Pemeriksaan Laboratorium Dasar', 'tindakan', 'Cek gula darah / kolesterol / asam urat', 65000, 'Paket', null],
            ['OBT-001', 'Paracetamol 500 mg', 'obat', 'Obat penurun demam & pereda nyeri', 10000, 'Strip', 85],
            ['OBT-002', 'Amoxicillin 500 mg', 'obat', 'Antibiotik sesuai resep dokter', 25000, 'Strip', 42],
            ['OBT-003', 'Vitamin C 500 mg', 'obat', 'Suplemen daya tahan tubuh', 15000, 'Strip', 18],
            ['OBT-004', 'Antasida Doen', 'obat', 'Obat maag / asam lambung', 12000, 'Strip', 14],
            ['SKS-001', 'Surat Keterangan Sehat (SKS)', 'sks', 'Administrasi & cetak SKS resmi klinik (Tetap bayar)', 25000, 'Surat', null],
        ];

        $layanan = [];
        foreach ($layananData as [$kode, $nama, $jenis, $desk, $tarif, $satuan, $stok]) {
            $item = Layanan::updateOrCreate(
                ['kode_layanan' => $kode],
                [
                    'nama_layanan' => $nama,
                    'jenis_item' => $jenis,
                    'deskripsi_layanan' => $desk,
                    'tarif_layanan' => $tarif,
                    'satuan' => $satuan,
                    'stok' => $stok,
                    'is_active' => true,
                ]
            );
            $layanan[$kode] = $item;

            if ($jenis === 'obat' && $item->obatLogs()->count() === 0) {
                ObatLog::create([
                    'layanan_id' => $item->id,
                    'tipe' => 'masuk',
                    'jumlah' => $stok + 10,
                    'stok_sebelum' => 0,
                    'stok_sesudah' => $stok + 10,
                    'keterangan' => 'Restock awal farmasi Klinik DSM',
                    'user_id' => $admin->id,
                    'tanggal' => now()->subDays(10),
                ]);
            }
        }

        // 5. Data Pasien Demo (UNISA & Umum)
        $pasienList = [
            ['RM-2026-00001', '2511501099', 'Aisyah Putri Rahma', 'Perempuan', '2005-03-14', '081234567801', 'Jl. Ringroad Barat, Gamping, Sleman', 'mahasiswa_unisa', 'Poli Umum'],
            ['RM-2026-00002', '2511501088', 'Budi Santoso', 'Laki-laki', '2004-08-12', '081234567802', 'Nogotirto, Gamping, Sleman', 'mahasiswa_unisa', 'Poli Umum'],
            ['RM-2026-00003', null, 'Dewi Lestari', 'Perempuan', '1997-11-22', '081234567803', 'Godean, Sleman, Yogyakarta', 'umum', 'Poli Umum'],
            ['RM-2026-00004', null, 'Rizky Maulana', 'Laki-laki', '1999-05-05', '081234567804', 'Mlati, Sleman, Yogyakarta', 'umum', 'Poli Gigi'],
            ['RM-2026-00005', '2511501077', 'Siti Nurhaliza', 'Perempuan', '2006-01-30', '081234567805', 'Asrama Kampus UNISA Yogyakarta', 'mahasiswa_unisa', 'Poli Umum'],
        ];

        $pasien = [];
        foreach ($pasienList as [$rmNo, $nim, $nama, $jk, $tgl, $telp, $alamat, $status, $poli]) {
            $pasien[] = Pasien::updateOrCreate(
                ['no_rm' => $rmNo],
                [
                    'nim_ktm' => $nim,
                    'nama_pasien' => $nama,
                    'jenis_kelamin' => $jk,
                    'tanggal_lahir' => $tgl,
                    'no_telepon' => $telp,
                    'alamat' => $alamat,
                    'status_warga' => $status,
                    'poli_tujuan' => $poli,
                ]
            );
        }

        // Skip transaksi seed jika sudah ada agar idempotent
        if (Transaksi::count() > 0) {
            return;
        }

        // Skenario 1: Aisyah (Mahasiswa UNISA) — Konsultasi + Obat + SKS (Layanan & Obat Rp 0 DSM, SKS Rp 25.000!)
        $rm1 = RekamMedis::create([
            'no_kunjungan' => 'KJ-' . now()->format('ymd') . '-001',
            'pasien_id' => $pasien[0]->id,
            'user_id' => $dokter->id,
            'tanggal_periksa' => now()->subMinutes(40),
            'poli_tujuan' => 'Poli Umum',
            'keluhan' => 'Cek kesehatan untuk syarat ujian praktikum',
            'catatan_pelayanan' => 'Kondisi umum baik, tanda vital normal.',
            'hasil_pemeriksaan' => 'Sehat Jasmani dan Rohani',
            'berat_badan' => '52 kg',
            'tinggi_badan' => '160 cm',
            'tekanan_darah' => '115/75 mmHg',
            'golongan_darah' => 'O',
            'status_verifikasi_diskon' => true,
        ]);

        $trx1 = Transaksi::create([
            'kode_transaksi' => 'TRX-' . now()->format('ymd') . '-001',
            'pasien_id' => $pasien[0]->id,
            'rekam_medis_id' => $rm1->id,
            'user_id' => $kasir->id,
            'diskon_id' => $diskonMhs->id,
            'tanggal_transaksi' => now()->subMinutes(35),
            'catatan' => 'Mahasiswa UNISA: Konsultasi & Obat ditanggung DSM, SKS tetap bayar.',
        ]);
        DetailTransaksi::create(['transaksi_id' => $trx1->id, 'layanan_id' => $layanan['LYN-001']->id, 'nama_item' => $layanan['LYN-001']->nama_layanan, 'jenis_item' => 'konsultasi', 'jumlah' => 1, 'harga_satuan' => 35000, 'subtotal' => 35000, 'kena_diskon' => true]);
        DetailTransaksi::create(['transaksi_id' => $trx1->id, 'layanan_id' => $layanan['OBT-003']->id, 'nama_item' => $layanan['OBT-003']->nama_layanan, 'jenis_item' => 'obat', 'jumlah' => 1, 'harga_satuan' => 15000, 'subtotal' => 15000, 'kena_diskon' => true]);
        DetailTransaksi::create(['transaksi_id' => $trx1->id, 'layanan_id' => $layanan['SKS-001']->id, 'nama_item' => $layanan['SKS-001']->nama_layanan, 'jenis_item' => 'sks', 'jumlah' => 1, 'harga_satuan' => 25000, 'subtotal' => 25000, 'kena_diskon' => false]);
        $trx1->hitungUlangTotal();

        SuratKeteranganSehat::create([
            'nomor_surat' => SuratKeteranganSehat::generateNomorSurat(),
            'pasien_id' => $pasien[0]->id,
            'rekam_medis_id' => $rm1->id,
            'transaksi_id' => $trx1->id,
            'user_id' => $dokter->id,
            'tanggal_terbit' => now()->toDateString(),
            'keperluan' => 'Persyaratan Ujian Praktikum',
            'hasil_pemeriksaan' => 'Sehat Jasmani dan Rohani',
            'berat_badan' => '52 kg',
            'tinggi_badan' => '160 cm',
            'tekanan_darah' => '115/75 mmHg',
            'golongan_darah' => 'O',
            'status_validasi' => 'tervalidasi',
        ]);

        // Skenario 2: Budi Santoso (Mahasiswa UNISA, tanpa SKS -> Rp 0 Klaim Gratis DSM!)
        $trx2 = Transaksi::create([
            'kode_transaksi' => 'TRX-' . now()->format('ymd') . '-002',
            'pasien_id' => $pasien[1]->id,
            'user_id' => $kasir->id,
            'diskon_id' => $diskonMhs->id,
            'tanggal_transaksi' => now()->subMinutes(20),
            'catatan' => 'Klaim gratis penuh DSM (tanpa SKS).',
        ]);
        DetailTransaksi::create(['transaksi_id' => $trx2->id, 'layanan_id' => $layanan['LYN-001']->id, 'nama_item' => $layanan['LYN-001']->nama_layanan, 'jenis_item' => 'konsultasi', 'jumlah' => 1, 'harga_satuan' => 35000, 'subtotal' => 35000, 'kena_diskon' => true]);
        DetailTransaksi::create(['transaksi_id' => $trx2->id, 'layanan_id' => $layanan['OBT-001']->id, 'nama_item' => $layanan['OBT-001']->nama_layanan, 'jenis_item' => 'obat', 'jumlah' => 1, 'harga_satuan' => 10000, 'subtotal' => 10000, 'kena_diskon' => true]);
        $trx2->hitungUlangTotal();

        // Skenario 3: Dewi Lestari (Umum, Dibayar Sebagian / Tunggakan FR-11!)
        $trx3 = Transaksi::create([
            'kode_transaksi' => 'TRX-' . now()->format('ymd') . '-003',
            'pasien_id' => $pasien[2]->id,
            'user_id' => $kasir->id,
            'tanggal_transaksi' => now()->subHours(2),
            'catatan' => 'Simulasi pembayaran sebagian (sisa piutang).',
        ]);
        DetailTransaksi::create(['transaksi_id' => $trx3->id, 'layanan_id' => $layanan['LYN-001']->id, 'nama_item' => $layanan['LYN-001']->nama_layanan, 'jenis_item' => 'konsultasi', 'jumlah' => 1, 'harga_satuan' => 35000, 'subtotal' => 35000, 'kena_diskon' => true]);
        DetailTransaksi::create(['transaksi_id' => $trx3->id, 'layanan_id' => $layanan['TND-003']->id, 'nama_item' => $layanan['TND-003']->nama_layanan, 'jenis_item' => 'tindakan', 'jumlah' => 1, 'harga_satuan' => 65000, 'subtotal' => 65000, 'kena_diskon' => true]);
        DetailTransaksi::create(['transaksi_id' => $trx3->id, 'layanan_id' => $layanan['OBT-002']->id, 'nama_item' => $layanan['OBT-002']->nama_layanan, 'jenis_item' => 'obat', 'jumlah' => 1, 'harga_satuan' => 25000, 'subtotal' => 25000, 'kena_diskon' => true]);
        $trx3->hitungUlangTotal();

        Pembayaran::create([
            'kode_pembayaran' => 'PAY-' . now()->format('ymd') . '-001',
            'transaksi_id' => $trx3->id,
            'metode_pembayaran_id' => $tunai->id,
            'user_id' => $kasir->id,
            'tanggal_pembayaran' => now()->subHours(2)->addMinutes(5),
            'nominal_bayar' => 50000,
            'nominal_diterapkan' => 50000,
            'kembalian' => 0,
            'status_pembayaran' => 'berhasil',
            'keterangan' => 'DP / Cicilan pertama',
        ]);
        $trx3->hitungUlangTotal();

        // Skenario 4: Transaksi Lunas Kemarin & Hari Ini (untuk grafik Dashboard & Laporan!)
        $trx4 = Transaksi::create([
            'kode_transaksi' => 'TRX-' . now()->subDays(2)->format('ymd') . '-001',
            'pasien_id' => $pasien[3]->id,
            'user_id' => $kasir->id,
            'tanggal_transaksi' => now()->subDays(2),
        ]);
        DetailTransaksi::create(['transaksi_id' => $trx4->id, 'layanan_id' => $layanan['LYN-002']->id, 'nama_item' => $layanan['LYN-002']->nama_layanan, 'jenis_item' => 'konsultasi', 'jumlah' => 1, 'harga_satuan' => 50000, 'subtotal' => 50000, 'kena_diskon' => true]);
        DetailTransaksi::create(['transaksi_id' => $trx4->id, 'layanan_id' => $layanan['TND-002']->id, 'nama_item' => $layanan['TND-002']->nama_layanan, 'jenis_item' => 'tindakan', 'jumlah' => 1, 'harga_satuan' => 35000, 'subtotal' => 35000, 'kena_diskon' => true]);
        $trx4->hitungUlangTotal();
        Pembayaran::create([
            'kode_pembayaran' => 'PAY-' . now()->subDays(2)->format('ymd') . '-001',
            'transaksi_id' => $trx4->id,
            'metode_pembayaran_id' => $qris->id,
            'user_id' => $kasir->id,
            'tanggal_pembayaran' => now()->subDays(2)->addMinutes(5),
            'nominal_bayar' => 85000,
            'nominal_diterapkan' => 85000,
            'kembalian' => 0,
            'referensi_non_tunai' => 'QRIS-2612-8841',
            'status_pembayaran' => 'berhasil',
        ]);
        $trx4->hitungUlangTotal();

        $trx5 = Transaksi::create([
            'kode_transaksi' => 'TRX-' . now()->subDay()->format('ymd') . '-001',
            'pasien_id' => $pasien[4]->id,
            'user_id' => $kasir->id,
            'diskon_id' => $diskonMhs->id,
            'tanggal_transaksi' => now()->subDay(),
        ]);
        DetailTransaksi::create(['transaksi_id' => $trx5->id, 'layanan_id' => $layanan['LYN-001']->id, 'nama_item' => $layanan['LYN-001']->nama_layanan, 'jenis_item' => 'konsultasi', 'jumlah' => 1, 'harga_satuan' => 35000, 'subtotal' => 35000, 'kena_diskon' => true]);
        DetailTransaksi::create(['transaksi_id' => $trx5->id, 'layanan_id' => $layanan['SKS-001']->id, 'nama_item' => $layanan['SKS-001']->nama_layanan, 'jenis_item' => 'sks', 'jumlah' => 1, 'harga_satuan' => 25000, 'subtotal' => 25000, 'kena_diskon' => false]);
        $trx5->hitungUlangTotal();
        Pembayaran::create([
            'kode_pembayaran' => 'PAY-' . now()->subDay()->format('ymd') . '-001',
            'transaksi_id' => $trx5->id,
            'metode_pembayaran_id' => $tunai->id,
            'user_id' => $kasir->id,
            'tanggal_pembayaran' => now()->subDay()->addMinutes(10),
            'nominal_bayar' => 50000,
            'nominal_diterapkan' => 25000,
            'kembalian' => 25000,
            'status_pembayaran' => 'berhasil',
        ]);
        $trx5->hitungUlangTotal();

        $trx6 = Transaksi::create([
            'kode_transaksi' => 'TRX-' . now()->format('ymd') . '-004',
            'pasien_id' => $pasien[2]->id,
            'user_id' => $kasir->id,
            'tanggal_transaksi' => now()->subHours(4),
        ]);
        DetailTransaksi::create(['transaksi_id' => $trx6->id, 'layanan_id' => $layanan['TND-001']->id, 'nama_item' => $layanan['TND-001']->nama_layanan, 'jenis_item' => 'tindakan', 'jumlah' => 1, 'harga_satuan' => 15000, 'subtotal' => 15000, 'kena_diskon' => true]);
        DetailTransaksi::create(['transaksi_id' => $trx6->id, 'layanan_id' => $layanan['SKS-001']->id, 'nama_item' => $layanan['SKS-001']->nama_layanan, 'jenis_item' => 'sks', 'jumlah' => 1, 'harga_satuan' => 25000, 'subtotal' => 25000, 'kena_diskon' => false]);
        $trx6->hitungUlangTotal();
        Pembayaran::create([
            'kode_pembayaran' => 'PAY-' . now()->format('ymd') . '-002',
            'transaksi_id' => $trx6->id,
            'metode_pembayaran_id' => $tunai->id,
            'user_id' => $kasir->id,
            'tanggal_pembayaran' => now()->subHours(4)->addMinutes(4),
            'nominal_bayar' => 50000,
            'nominal_diterapkan' => 40000,
            'kembalian' => 10000,
            'status_pembayaran' => 'berhasil',
        ]);
        $trx6->hitungUlangTotal();
    }
}
