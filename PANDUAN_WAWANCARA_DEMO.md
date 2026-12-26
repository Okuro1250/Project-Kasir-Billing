# Panduan Demo Wawancara — Klinik DSM UNISA (dr. Melisa)

Gunakan urutan demo 5 menit ini agar seluruh kebutuhan hasil wawancara 17 November 2026 langsung terlihat jelas di depan stakeholder:

1. **Login sebagai `melisa` (`password`) — Petugas Klinik**
   - Tunjukkan **Dashboard** (pemasukan hari ini, tunggakan pasien, grafik 7 hari, peringatan stok obat menipis).
   - Buka **RME Ringkas → Input Pemeriksaan**: pilih pasien Mahasiswa UNISA, pilih *Konsultasi + Vitamin C + SKS*, centang *Verifikasi hak diskon DSM* & *Sekaligus terbitkan SKS* → Simpan.

2. **Login sebagai `nadia` (`password`) — Petugas Kasir**
   - Buka **Transaksi Kasir** (tampilan 3 kolom sesuai rancangan Figma SRS 4.3).
   - Pilih **Aisyah Putri Rahma (Mahasiswa UNISA)**: tunjukkan **Konsultasi (Rp 35.000) & Obat (Rp 15.000) otomatis didiskon 100% DSM (Rp 0)**, sedangkan **SKS (Rp 25.000) TETAP BAYAR**.
   - Input pembayaran Tunai `50000` → kembalian otomatis `Rp 25.000` → **Konfirmasi Pembayaran**.
   - Klik **Cetak Struk** (tunjukkan catatan *"Pengambilan obat dilakukan setelah pembayaran lunas"*) dan **Cetak SKS** (kop resmi & tanda tangan dokter).
   - Pilih **Budi Santoso (Mahasiswa UNISA tanpa SKS)**: tunjukkan total `Rp 0` → klik **Konfirmasi Klaim Gratis DSM**.
   - Pilih **Dewi Lestari (Pasien Umum — Dibayar Sebagian)**: tunjukkan sisa tunggakan `Rp 75.000` (status `Dibayar sebagian`), bayar sebagian lagi atau lunasi lewat Tunai / QRIS / Kartu.

3. **Login sebagai `admin` (`password`) — Admin DSM**
   - Tunjukkan **Master Layanan & Obat** (termasuk **Stok & Log Keluar-Masuk Obat** yang otomatis berkurang saat transaksi!).
   - Tunjukkan **Diskon DSM** (toggle aturan `berlaku_untuk_sks` = Tidak).
   - Tunjukkan **Laporan**: filter *Harian / Mingguan / Bulanan / Triwulan*, rekap metode bayar, rekap jenis item, daftar tunggakan, stok obat, klik **Ekspor CSV** dan **Cetak / PDF**.
   - Tunjukkan **Pengguna** (RBAC 3 role) dan **GitHub** repo tim (branch per fitur).

4. **Catatan untuk Revisi Bab V & VI Laporan SRS**
   - Screenshot setiap halaman hasil demo untuk mengisi Subbab **5.6 Hasil Implementasi Sistem (Screenshot)**.
   - Catat masukan dr. Melisa (misal format nomor SKS, kebijakan denda/tempo tunggakan, apakah butuh QRIS statis/dinamis sungguhan) untuk mengisi **BAB VI Evaluasi Kebutuhan Pengguna**.
