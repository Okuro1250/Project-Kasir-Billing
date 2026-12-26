# Sistem Informasi Manajemen Klinik DSM UNISA — Kasir & Billing (Laravel 13)

Implementasi full-stack (Frontend Blade + Bootstrap 5.3 + Chart.js & Backend Laravel 13 MVC) dari dokumen **SRS Kel 5 REVISI** untuk kebutuhan mata kuliah **RPL → TIRS → Pemrograman Fullstack**, Program Studi S1 Teknologi Informasi, Fakultas Sains dan Teknologi, Universitas 'Aisyiyah Yogyakarta.

## Teknologi yang Digunakan
- **Backend**: Laravel 13 (PHP 8.3 – 8.6), Eloquent ORM, Middleware RBAC (`bootstrap/app.php`)
- **Frontend**: Blade Template, Bootstrap 5.3.3, Bootstrap Icons 1.11.3, Chart.js 4.4.3, CSS kustom (`public/css/klinik.css`) tanpa ketergantungan build Node/Vite agar langsung siap demo
- **Database**: SQLite (default Laravel) atau MySQL / MariaDB (semua migrasi & query kompatibel keduanya)

## Cara Menjalankan Proyek (Lokal — Windows / Laragon / XAMPP / WSL)

1. Buat proyek Laravel 13 baru:
   ```bash
   composer create-project laravel/laravel klinik-dsm-unisa
   cd klinik-dsm-unisa
   ```
   *(Disarankan pastikan versi framework terbaru: `composer show laravel/framework` — rilis patch terbaru menutup advisories Desember 2026.)*

2. Salin & timpa seluruh isi folder dari paket ini ke dalam folder proyek Laravel:
   - `app/`
   - `bootstrap/app.php`
   - `database/migrations/` dan `database/seeders/DatabaseSeeder.php`
   - `public/css/` dan `public/js/`
   - `resources/views/`
   - `routes/web.php`
   - `tests/Feature/KlinikBillingTest.php`

   *(Jangan hapus `bootstrap/providers.php`, `config/`, `database/migrations/0001_01_01_000001_create_cache_table.php`, dan `0001_01_01_000002_create_jobs_table.php` bawaan Laravel.)*

3. Konfigurasi database di `.env`:
   - **Cara tercepat (SQLite)**: biarkan default `DB_CONNECTION=sqlite` dan pastikan file `database/database.sqlite` tersedia.
   - **Atau MySQL/MariaDB (Laragon/XAMPP)**: ubah `.env` menjadi:
     ```env
     DB_CONNECTION=mysql
     DB_HOST=127.0.0.1
     DB_PORT=3306
     DB_DATABASE=klinik_dsm_unisa
     DB_USERNAME=root
     DB_PASSWORD=
     ```

4. Jalankan migrasi & data dummy wawancara:
   ```bash
   php artisan migrate:fresh --seed
   ```

5. Jalankan server lokal & buka di browser:
   ```bash
   php artisan serve
   ```
   Akses `http://127.0.0.1:8000`

6. *(Opsional)* Jalankan pengujian otomatis QA:
   ```bash
   php artisan test --filter=KlinikBillingTest
   ```

## Akun Demo (Seeded)
Semua akun menggunakan kata sandi: `password`

| Role | Username | Email | Akses Utama |
|---|---|---|---|
| Admin Kasir | `admin` | `admin@unisa.ac.id` | Akses penuh (Kasir, Master Data, Pengguna, Laporan) |
| Petugas Kasir | `nadia` | `kasir@unisa.ac.id` | Kasir POS, Pasien, Riwayat, Cetak Struk/SKS, Laporan |
| Petugas Klinik | `melisa` | `dokter@unisa.ac.id` | Dashboard, Input RME, Validasi & Cetak SKS, Laporan |

## Pemetaan SRS (FR & UC) ke Kode

| Kebutuhan SRS | Implementasi Utama |
|---|---|
| FR-01: Login & Hak Akses Role | `AuthController`, `CheckRole`, `bootstrap/app.php`, `UserController` |
| FR-02: Pembayaran Tunai/Non-Tunai & Kembalian | `PembayaranController@store`, `public/js/klinik.js` |
| FR-03 & FR-04: Diskon DSM 100% (Kecuali SKS) | `Transaksi::hitungUlangTotal()`, `DiskonController`, `detail_transaksi.kena_diskon` |
| FR-05: Cetak Struk / Kuitansi | `TransaksiController@struk`, `resources/views/transaksi/struk.blade.php` |
| FR-06 & FR-10: Pencarian & Status Pembayaran | `TransaksiController@index`, `TransaksiController@riwayat` |
| FR-07: Laporan Harian/Mingguan/Bulanan/Triwulan + Ekspor | `LaporanController` (`exportCsv`, `cetak`), `obat_logs` |
| FR-08 & FR-09: SKS Berbayar & Cetak Surat | `SksController`, `resources/views/sks/cetak.blade.php` |
| FR-11: Tunggakan / Pembayaran Sebagian | `PembayaranController@store`, `transaksi.sisa_tunggakan` |
| FR-12: Dashboard Ringkasan Real-Time | `DashboardController`, `resources/views/dashboard/index.blade.php` |
