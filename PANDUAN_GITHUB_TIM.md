# Panduan GitHub 1 Repository & Pembagian Branch Per Fitur (Kelompok 5)

Agar seluruh anggota Kelompok 5 (7 orang) dapat berkontribusi **per fitur** pada **1 repository GitHub bersama**, gunakan alur **Feature Branch + Pull Request**.

## 1. Setup Awal Repository (Dilakukan oleh PM / Pemilik Repo)

Misal repository dibuat di akun GitHub tim (contoh: `https://github.com/Ipuljoo/klinik-dsm-unisa.git`):

```bash
cd klinik-dsm-unisa
git init
git branch -M main
git add .
git commit -m "chore: inisialisasi proyek Laravel 13 klinik-dsm-unisa"
git remote add origin https://github.com/Ipuljoo/klinik-dsm-unisa.git
git push -u origin main
```

Tambahkan ke-6 anggota lain di GitHub: **Settings → Collaborators → Add people**.

---

## 2. Pembagian Branch Per Fitur (7 Anggota)

Setiap anggota membuat branch masing-masing dari `main`, mengerjakan & commit file bagiannya, lalu push & buka **Pull Request (PR)** ke `main`:

| Anggota (NIM) | Peran | Nama Branch | File / Fitur Utama |
|---|---|---|---|
| **Fachrur Rizqi Kuntarto** (`2511501022`) | PM, Setup & Auth RBAC | `feat/auth-rbac` | `bootstrap/app.php`, `CheckRole.php`, `AuthController.php`, `layouts/app.blade.php`, `auth/login.blade.php`, `BantuanController.php`, `bantuan/index.blade.php` |
| **Umar** (`2511501006`) | Database & Master Layanan/Obat/Metode | `feat/database-master-layanan` | `database/migrations/*`, `DatabaseSeeder.php`, `LayananController.php`, `MetodePembayaranController.php`, `Layanan.php`, `ObatLog.php`, `MetodePembayaran.php`, `views/layanan/*`, `views/metode_pembayaran/*` |
| **Ganes Aravat** (`2511501045`) | UI/UX Kasir POS | `feat/ui-kasir-pos` | `public/css/klinik.css`, `public/js/klinik.js`, `resources/views/transaksi/index.blade.php`, `resources/views/layouts/print.blade.php` |
| **Ananda Muhammad Syaiful Hadjim** (`2511501053`) | Backend Billing, Pembayaran & QA | `feat/billing-pembayaran-qa` | `Transaksi.php`, `DetailTransaksi.php`, `Pembayaran.php`, `TransaksiController.php`, `PembayaranController.php`, `tests/Feature/KlinikBillingTest.php` |
| **Kurnia Ramadhani** (`2511501030`) | Data Pasien, RME & SKS | `feat/pasien-rme-sks` | `Pasien.php`, `RekamMedis.php`, `SuratKeteranganSehat.php`, `PasienController.php`, `RekamMedisController.php`, `SksController.php`, `views/pasien/*`, `views/rekam_medis/*`, `views/sks/*` |
| **Ananda Muthia Maghfira Salsabilla** (`2511501014`) | Diskon DSM & Pengguna | `feat/diskon-pengguna` | `Diskon.php`, `User.php`, `DiskonController.php`, `UserController.php`, `views/diskon/*`, `views/users/*` |
| **Fidela Iffah Ardiningrum** (`2511501037`) | Dashboard, Riwayat, Struk & Laporan | `feat/dashboard-laporan-struk` | `DashboardController.php`, `LaporanController.php`, `views/dashboard/*`, `views/transaksi/riwayat.blade.php`, `views/transaksi/show.blade.php`, `views/transaksi/struk.blade.php`, `views/laporan/*` |

*(File bersama seperti `routes/web.php` di-update oleh PM saat review PR atau disepakati agar tidak konflik.)*

---

## 3. Alur Push Tiap Anggota (Dari Laptop Masing-Masing)

1. **Clone repo** (sekali di awal):
   ```bash
   git clone https://github.com/Ipuljoo/klinik-dsm-unisa.git
   cd klinik-dsm-unisa
   composer install
   cp .env.example .env
   php artisan key:generate
   php artisan migrate:fresh --seed
   ```

2. **Buat branch fitur** sesuai tabel di atas:
   ```bash
   git checkout main
   git pull origin main
   git checkout -b feat/nama-fitur-kamu
   ```

3. **Simpan perubahan fitur kamu & push**:
   ```bash
   git status
   git add <path/file-fitur-kamu>
   git commit -m "feat(modul): deskripsi singkat perubahan"
   git push -u origin feat/nama-fitur-kamu
   ```

4. **Buat Pull Request di GitHub**:
   - Buka repo di GitHub → klik **Compare & pull request** → arahkan ke branch `main`.
   - PM mengecek tidak ada conflict lalu klik **Merge pull request**.
   - Setelah di-merge, anggota lain menjalankan `git checkout main && git pull origin main` agar semua laptop selalu sinkron!

### Aturan Anti-Conflict (Wajib Diingat Tim)
- **Jangan pernah push file `.env`, `vendor/`, atau `database/database.sqlite`** (pastikan sudah ada di `.gitignore` bawaan Laravel).
- **Selalu `git pull origin main`** sebelum mulai edit fitur baru.
- Gunakan pesan commit rapi: `feat(...)`, `fix(...)`, `style(...)`, `test(...)`, `docs(...)`.
