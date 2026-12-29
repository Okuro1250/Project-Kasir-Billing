<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\BantuanController;
use App\Http\Controllers\DiskonController;
use App\Http\Controllers\DokterController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\LayananController;
use App\Http\Controllers\MetodePembayaranController;
use App\Http\Controllers\NavigationPageController;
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
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::post('/login/admin', [AuthController::class, 'loginAdmin'])->name('login.admin');
    Route::post('/login/kasir', [AuthController::class, 'loginKasir'])->name('login.kasir');
});

// Authenticated routes
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Kerangka halaman Kasir Billing (sementara aman dari View [laporan.index] not found)
    Route::middleware('role:admin,kasir')->get('/dashboard', [NavigationPageController::class, 'dashboard'])->name('dashboard');

    Route::middleware('role:kasir')->group(function () {
        Route::get('/rekam-medis', [NavigationPageController::class, 'rekamMedis'])->name('rekam-medis.index');
        Route::get('/tagihan', [NavigationPageController::class, 'tagihan'])->name('tagihan.index');
        Route::get('/transaksi', [NavigationPageController::class, 'transaksi'])->name('transaksi.index');
        Route::get('/bukti-pembayaran', [NavigationPageController::class, 'buktiPembayaran'])->name('bukti-pembayaran.index');
        Route::get('/dokumen-klinis', [NavigationPageController::class, 'dokumenKlinis'])->name('dokumen-klinis.index');
    });

    // Menu Admin Kasir diarahkan ke Controller fitur aktif
    Route::middleware('role:admin')->group(function () {
        Route::get('/riwayat-transaksi', [TransaksiController::class, 'riwayat'])->name('riwayat-transaksi.index');
        Route::get('/dokter', [DokterController::class, 'index'])->name('dokter.index');
        Route::get('/tarif-layanan', fn () => redirect()->route('dokter.index'))->name('tarif-layanan.index');
    });

    Route::get('/bantuan', [BantuanController::class, 'index'])->name('bantuan.index');

    // Data Pasien (Admin, Kasir, Petugas Klinik)
    Route::resource('pasien', PasienController::class);

    // Rekam Medis Elektronik Ringkas (UC-01)
    Route::get('rekam-medis/{rekam_medi}', [RekamMedisController::class, 'show'])->whereNumber('rekam_medi')->name('rekam-medis.show');
    Route::middleware('role:admin,petugas_klinik')->group(function () {
        Route::get('rekam-medis/create', [RekamMedisController::class, 'create'])->name('rekam-medis.create');
        Route::post('rekam-medis', [RekamMedisController::class, 'store'])->name('rekam-medis.store');
        Route::delete('rekam-medis/{rekam_medi}', [RekamMedisController::class, 'destroy'])->whereNumber('rekam_medi')->name('rekam-medis.destroy');
    });

    // Surat Keterangan Sehat / SKS (FR-08, FR-09, UC-10)
    Route::get('sks', [SksController::class, 'index'])->name('sks.index');
    Route::get('sks/{sks}/cetak', [SksController::class, 'cetak'])->whereNumber('sks')->name('sks.cetak');
    Route::middleware('role:admin,petugas_klinik')->group(function () {
        Route::get('sks/create', [SksController::class, 'create'])->name('sks.create');
        Route::post('sks', [SksController::class, 'store'])->name('sks.store');
        Route::patch('sks/{sks}/validasi', [SksController::class, 'validasi'])->whereNumber('sks')->name('sks.validasi');
        Route::delete('sks/{sks}', [SksController::class, 'destroy'])->whereNumber('sks')->name('sks.destroy');
    });

    // Riwayat & Detail Transaksi + Struk (FR-05, FR-06, FR-10, UC-09, UC-13)
    Route::get('riwayat', [TransaksiController::class, 'riwayat'])->name('transaksi.riwayat');
    Route::get('transaksi/{transaksi}/detail', [TransaksiController::class, 'show'])->whereNumber('transaksi')->name('transaksi.show');
    Route::get('transaksi/{transaksi}/struk', [TransaksiController::class, 'struk'])->whereNumber('transaksi')->name('transaksi.struk');

    // Kasir & Billing POS (Admin & Kasir: FR-02, FR-03, FR-04, UC-02..UC-08)
    Route::middleware('role:admin,kasir')->group(function () {
        Route::post('transaksi', [TransaksiController::class, 'store'])->name('transaksi.store');
        Route::post('transaksi/{transaksi}/item', [TransaksiController::class, 'tambahItem'])->whereNumber('transaksi')->name('transaksi.item.store');
        Route::delete('transaksi/{transaksi}/item/{detail}', [TransaksiController::class, 'hapusItem'])->whereNumber('transaksi')->whereNumber('detail')->name('transaksi.item.destroy');
        Route::patch('transaksi/{transaksi}/diskon', [TransaksiController::class, 'terapkanDiskon'])->whereNumber('transaksi')->name('transaksi.diskon');
        Route::delete('transaksi/{transaksi}', [TransaksiController::class, 'destroy'])->whereNumber('transaksi')->name('transaksi.destroy');

        Route::post('transaksi/{transaksi}/bayar', [PembayaranController::class, 'store'])->whereNumber('transaksi')->name('pembayaran.store');
        Route::patch('pembayaran/{pembayaran}/batal', [PembayaranController::class, 'batal'])->whereNumber('pembayaran')->name('pembayaran.batal');
    });

    // Laporan & Export (Admin, Kasir, Petugas Klinik: FR-07, FR-11, UC-12)
    Route::get('laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
    Route::get('laporan/export-csv', [LaporanController::class, 'exportCsv'])->name('laporan.export');

    // Master Data & Pengguna (Khusus Admin Kasir: UC-14, UC-15, FR-01)
    Route::middleware('role:admin')->group(function () {
        Route::resource('layanan', LayananController::class)->except(['show']);
        Route::post('layanan/{layanan}/stok', [LayananController::class, 'updateStok'])->whereNumber('layanan')->name('layanan.stok');

        Route::resource('diskon', DiskonController::class)->except(['show']);

        Route::get('metode-pembayaran', [MetodePembayaranController::class, 'index'])->name('metode-pembayaran.index');
        Route::post('metode-pembayaran', [MetodePembayaranController::class, 'store'])->name('metode-pembayaran.store');
        Route::put('metode-pembayaran/{metodePembayaran}', [MetodePembayaranController::class, 'update'])->whereNumber('metodePembayaran')->name('metode-pembayaran.update');
        Route::delete('metode-pembayaran/{metodePembayaran}', [MetodePembayaranController::class, 'destroy'])->whereNumber('metode-pembayaran')->name('metode-pembayaran.destroy');

        Route::resource('users', UserController::class)->except(['show']);
    });
});