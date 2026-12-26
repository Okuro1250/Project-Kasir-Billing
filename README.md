<<<<<<< HEAD
<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework.

In addition, [Laracasts](https://laracasts.com) contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

You can also watch bite-sized lessons with real-world projects on [Laravel Learn](https://laravel.com/learn), where you will be guided through building a Laravel application from scratch while learning PHP fundamentals.

## Agentic Development

Laravel's predictable structure and conventions make it ideal for AI coding agents like Claude Code, Cursor, and GitHub Copilot. Install [Laravel Boost](https://laravel.com/docs/ai) to supercharge your AI workflow:

```bash
composer require laravel/boost --dev

php artisan boost:install
```

Boost provides your agent 15+ tools and skills that help agents build Laravel applications while following best practices.

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
=======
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
>>>>>>> fc2a73ee6d1fa1a08dca5b716838a4a4a1896548
