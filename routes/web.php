
<?php

use App\Http\Controllers\AntrianController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BantuanController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DiskonController;
use App\Http\Controllers\DokumenKlinisController;
use App\Http\Controllers\DokumenRmeController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\MetodePembayaranController;
use App\Http\Controllers\PasienController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\RekamMedisController;
use App\Http\Controllers\SksController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Redirect root ke dashboard atau login
Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

// Guest / Autentikasi (FR-01)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');

    Route::post('/login/admin', [AuthController::class, 'loginAdmin'])->name('login.admin');

    Route::post('/login/kasir', [AuthController::class, 'loginKasir'])->name('login.kasir');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Dashboard Kasir Billing
    Route::middleware('role:admin,kasir')
        ->get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Halaman khusus Kasir
    Route::middleware('role:kasir')->group(function () {
        Route::get('/tagihan', [TransaksiController::class, 'index'])->name('tagihan.index');
        Route::get('/transaksi', [TransaksiController::class, 'index'])->name('transaksi.index');
        Route::get('/bukti-pembayaran', [PembayaranController::class, 'index'])->name('bukti-pembayaran.index');
    });

    Route::middleware('role:admin,kasir,petugas_klinik')
        ->get('/rekam-medis', [RekamMedisController::class, 'index'])
        ->name('rekam-medis.index');

    // Menu khusus Admin
    Route::middleware('role:admin')->group(function () {
        Route::get('/riwayat-transaksi', [TransaksiController::class, 'riwayat'])->name('riwayat-transaksi.index');
        Route::get('/tarif-layanan', [LayananController::class, 'index'])->name('tarif-layanan.index');
        Route::get('/diskon', [DiskonController::class, 'index'])->name('diskon.index');
    });

    Route::get('/bantuan', [BantuanController::class, 'index'])->name('bantuan.index');

    // Antrian, Dokumen Klinis, dan Integrasi Dokumen RME
    Route::middleware('role:admin,kasir,petugas_klinik')->group(function () {
        Route::get('/antrian', [AntrianController::class, 'index'])->name('antrian.index');

        // Dokumen Klinis
        Route::get('/dokumen-klinis', [DokumenKlinisController::class, 'index'])->name('dokumen-klinis.index');
        Route::get('/dokumen-klinis/create', [DokumenKlinisController::class, 'create'])->name('dokumen-klinis.create');
        Route::post('/dokumen-klinis', [DokumenKlinisController::class, 'store'])->name('dokumen-klinis.store');
        Route::get('/dokumen-klinis/{dokumen}/cetak', [DokumenKlinisController::class, 'cetak'])
            ->whereNumber('dokumen')
            ->name('dokumen-klinis.cetak');

        // Integrasi Dokumen RME Kelompok Uli
        Route::get('/dokumen-rme', [DokumenRmeController::class, 'index'])
            ->name('dokumen-rme.index');

        Route::get('/antrian-resep', [AntrianController::class, 'resep'])->name('antrian.resep');
    });

    // Pengelolaan Antrian dan Resep
    Route::middleware('role:admin,petugas_klinik')->group(function () {
        Route::post('/antrian', [AntrianController::class, 'store'])->name('antrian.store');
        Route::patch('/antrian/{antrian}/status', [AntrianController::class, 'updateStatus'])
            ->whereNumber('antrian')
            ->name('antrian.status');

        Route::post('/antrian-resep', [AntrianController::class, 'storeResep'])->name('antrian.resep.store');
        Route::patch('/antrian-resep/{antrianResep}/status', [AntrianController::class, 'updateResepStatus'])
            ->whereNumber('antrianResep')
            ->name('antrian.resep.status');
    });

    // Data Pasien
    Route::resource('pasien', PasienController::class);

    // Rekam Medis Elektronik Ringkas
    Route::get('rekam-medis/{rekam_medi}', [RekamMedisController::class, 'show'])
        ->whereNumber('rekam_medi')
        ->name('rekam-medis.show');

    Route::middleware('role:admin,petugas_klinik')->group(function () {
        Route::get('rekam-medis/create', [RekamMedisController::class, 'create'])->name('rekam-medis.create');
        Route::post('rekam-medis', [RekamMedisController::class, 'store'])->name('rekam-medis.store');
        Route::delete('rekam-medis/{rekam_medi}', [RekamMedisController::class, 'destroy'])
            ->whereNumber('rekam_medi')
            ->name('rekam-medis.destroy');
    });

    // Surat Keterangan Sehat / SKS
    Route::get('sks', [SksController::class, 'index'])->name('sks.index');
    Route::get('sks/{sks}/cetak', [SksController::class, 'cetak'])
        ->whereNumber('sks')
        ->name('sks.cetak');

    Route::middleware('role:admin,petugas_klinik')->group(function () {
        Route::get('sks/create', [SksController::class, 'create'])->name('sks.create');
        Route::post('sks', [SksController::class, 'store'])->name('sks.store');
        Route::patch('sks/{sks}/validasi', [SksController::class, 'validasi'])
            ->whereNumber('sks')
            ->name('sks.validasi');
        Route::delete('sks/{sks}', [SksController::class, 'destroy'])
            ->whereNumber('sks')
            ->name('sks.destroy');
    });

    // Riwayat, Detail Transaksi, dan Struk
    Route::get('riwayat', [TransaksiController::class, 'riwayat'])->name('transaksi.riwayat');
    Route::get('transaksi/{transaksi}/detail', [TransaksiController::class, 'show'])
        ->whereNumber('transaksi')
        ->name('transaksi.show');
    Route::get('transaksi/{transaksi}/struk', [TransaksiController::class, 'struk'])
        ->whereNumber('transaksi')
        ->name('transaksi.struk');

    // Kasir & Billing POS
    Route::middleware('role:admin,kasir')->group(function () {
        Route::post('transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
        Route::post('transaksi/{transaksi}/item', [TransaksiController::class, 'tambahItem'])
            ->whereNumber('transaksi')
            ->name('transaksi.item.store');
        Route::delete('transaksi/{transaksi}/item/{detail}', [TransaksiController::class, 'hapusItem'])
            ->whereNumber('transaksi')
            ->whereNumber('detail')
            ->name('transaksi.item.destroy');
        Route::patch('transaksi/{transaksi}/diskon', [TransaksiController::class, 'terapkanDiskon'])
            ->whereNumber('transaksi')
            ->name('transaksi.diskon');
        Route::delete('transaksi/{transaksi}', [TransaksiController::class, 'destroy'])
            ->whereNumber('transaksi')
            ->name('transaksi.destroy');

        Route::post('transaksi/{transaksi}/bayar', [PembayaranController::class, 'store'])
            ->whereNumber('transaksi')
            ->name('pembayaran.store');
        Route::patch('pembayaran/{pembayaran}/batal', [PembayaranController::class, 'batal'])
            ->whereNumber('pembayaran')
            ->name('pembayaran.batal');
    });

    // Laporan & Export
    Route::middleware('role:admin,kasir')->group(function () {
        Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
        Route::get('laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
        Route::get('laporan/export-csv', [LaporanController::class, 'exportCsv'])->name('laporan.export');
    });

    // Master Data & Pengguna (Khusus Admin)
    Route::middleware('role:admin')->group(function () {
        Route::resource('layanan', LayananController::class)->except(['show', 'index']);
        Route::post('layanan/{layanan}/stok', [LayananController::class, 'updateStok'])
            ->whereNumber('layanan')
            ->name('layanan.stok');

        Route::resource('diskon', DiskonController::class)->except(['show', 'index']);

        Route::get('metode-pembayaran', [MetodePembayaranController::class, 'index'])->name('metode-pembayaran.index');
        Route::post('metode-pembayaran', [MetodePembayaranController::class, 'store'])->name('metode-pembayaran.store');
        Route::put('metode-pembayaran/{metodePembayaran}', [MetodePembayaranController::class, 'update'])
            ->whereNumber('metodePembayaran')
            ->name('metode-pembayaran.update');
        Route::delete('metode-pembayaran/{metodePembayaran}', [MetodePembayaranController::class, 'destroy'])
            ->whereNumber('metodePembayaran')
            ->name('metode-pembayaran.destroy');

        Route::resource('users', UserController::class)->except(['show']);
    });
});
