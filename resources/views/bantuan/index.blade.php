@extends('layouts.app')
@section('title', 'Pusat Bantuan')
@section('page-title', 'Pusat Bantuan &amp; Panduan Demo')
@section('page-subtitle', 'Ringkasan alur kerja sistem untuk wawancara Klinik DSM UNISA')

@section('content')
<div class="row g-3">
    <div class="col-lg-7">
        <div class="dsm-card p-4">
            <h2 class="h6 fw-bold mb-3">Alur Kerja Sesuai SRS Kelompok 5</h2>
            <ol class="small d-flex flex-column gap-2 ps-3 mb-0">
                <li><strong>Petugas Klinik (dr. Melisa):</strong> Login &rarr; buka menu <em>RME Ringkas</em> &rarr; input pemeriksaan pasien, pilih layanan/obat/SKS, centang kirim ke antrean kasir.</li>
                <li><strong>Petugas Kasir (Nadia Rahma):</strong> Buka <em>Transaksi Kasir</em> &rarr; pilih antrean pasien &rarr; sistem otomatis menghitung diskon DSM 100% (layanan &amp; obat Rp 0 untuk warga UNISA) sementara <strong>biaya SKS tetap dibayar</strong>.</li>
                <li><strong>Verifikasi Pembayaran:</strong> Pilih metode (Tunai, Kartu, QRIS, atau Klaim DSM), masukkan nominal (mendukung uang pas, kembalian otomatis, atau pembayaran sebagian/tunggakan), klik <em>Konfirmasi Pembayaran</em>.</li>
                <li><strong>Cetak Bukti:</strong> Setelah lunas, klik <em>Cetak Struk</em> dan (jika ada item SKS) <em>Cetak SKS</em>.</li>
                <li><strong>Admin DSM / Pengelola:</strong> Kelola tarif, stok obat keluar-masuk, diskon, metode pembayaran, akun, dan pantau <em>Dashboard</em> serta <em>Laporan</em> (Harian/Mingguan/Bulanan/Triwulan, Ekspor CSV, Cetak PDF).</li>
            </ol>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="dsm-card p-4">
            <h2 class="h6 fw-bold mb-3">Akun Demo &amp; Hak Akses</h2>
            <div class="small d-flex flex-column gap-2">
                <div class="pos-info-box"><strong>Admin Kasir DSM</strong><br>Username: <code>admin</code> &bull; Password: <code>password</code><br><span class="text-muted">Akses penuh seluruh modul &amp; master data.</span></div>
                <div class="pos-info-box"><strong>Petugas Kasir (Nadia Rahma)</strong><br>Username: <code>nadia</code> &bull; Password: <code>password</code><br><span class="text-muted">Kasir POS, riwayat, pasien, cetak struk &amp; SKS, laporan.</span></div>
                <div class="pos-info-box"><strong>Petugas Klinik (dr. Melisa)</strong><br>Username: <code>melisa</code> &bull; Password: <code>password</code><br><span class="text-muted">Dashboard, input RME, validasi SKS, laporan.</span></div>
            </div>
        </div>
    </div>
</div>
@endsection
