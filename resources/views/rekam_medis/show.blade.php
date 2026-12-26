@extends('layouts.app')
@section('title', $rm->no_kunjungan)
@section('page-title', 'Detail RME ' . $rm->no_kunjungan)
@section('page-subtitle', $rm->pasien?->nama_pasien . ' • ' . $rm->tanggal_periksa->translatedFormat('d M Y H:i'))

@section('topbar-actions')
    @if($rm->transaksi && in_array(auth()->user()->role, ['admin', 'kasir']))
        <a href="{{ route('transaksi.index', ['selected' => $rm->transaksi->id]) }}" class="btn btn-dsm btn-sm">Buka di Kasir</a>
    @endif
    @if($rm->suratKeteranganSehat)
        <a href="{{ route('sks.cetak', $rm->suratKeteranganSehat) }}" target="_blank" class="btn btn-dsm-outline btn-sm">Cetak SKS</a>
    @endif
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-7">
        <div class="dsm-card p-4">
            <h2 class="h6 fw-bold mb-3">Ringkasan Pemeriksaan</h2>
            <div class="row g-2 small mb-3">
                <div class="col-6"><span class="text-muted d-block">Pasien</span><strong>{{ $rm->pasien?->nama_pasien }} ({{ $rm->pasien?->no_rm }})</strong></div>
                <div class="col-6"><span class="text-muted d-block">Pemeriksa</span><strong>{{ $rm->petugas?->name ?? '-' }}</strong></div>
                <div class="col-6"><span class="text-muted d-block">Poli</span>{{ $rm->poli_tujuan }}</div>
                <div class="col-6"><span class="text-muted d-block">Hak Diskon DSM</span>{{ $rm->status_verifikasi_diskon ? 'Terverifikasi' : 'Tidak' }}</div>
                <div class="col-3"><span class="text-muted d-block">BB</span>{{ $rm->berat_badan ?: '-' }}</div>
                <div class="col-3"><span class="text-muted d-block">TB</span>{{ $rm->tinggi_badan ?: '-' }}</div>
                <div class="col-3"><span class="text-muted d-block">Tensi</span>{{ $rm->tekanan_darah ?: '-' }}</div>
                <div class="col-3"><span class="text-muted d-block">Gol. Darah</span>{{ $rm->golongan_darah ?: '-' }}</div>
            </div>
            <div class="small border-top pt-3">
                <div class="mb-2"><span class="text-muted d-block">Keluhan</span>{{ $rm->keluhan ?: '-' }}</div>
                <div class="mb-2"><span class="text-muted d-block">Catatan Pelayanan / Resep</span>{{ $rm->catatan_pelayanan ?: '-' }}</div>
                <div><span class="text-muted d-block">Hasil Pemeriksaan</span><strong>{{ $rm->hasil_pemeriksaan }}</strong></div>
            </div>
        </div>
    </div>
    <div class="col-lg-5">
        <div class="dsm-card p-4">
            <h2 class="h6 fw-bold mb-3">Tautan Tagihan Kasir</h2>
            @if($rm->transaksi)
                <div class="d-flex justify-content-between small mb-2">
                    <span class="fw-semibold">{{ $rm->transaksi->kode_transaksi }}</span>
                    <span class="dsm-badge {{ $rm->transaksi->status_badge_class }}">{{ $rm->transaksi->status_label }}</span>
                </div>
                <ul class="list-group list-group-flush small mb-3">
                    @foreach($rm->transaksi->detailTransaksi as $d)
                        <li class="list-group-item px-0 d-flex justify-content-between">
                            <span>{{ $d->nama_item }} (x{{ $d->jumlah }})</span>
                            <span>Rp {{ number_format($d->subtotal, 0, ',', '.') }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="d-flex justify-content-between fw-bold">
                    <span>Total Tagihan</span><span>Rp {{ number_format($rm->transaksi->total_biaya, 0, ',', '.') }}</span>
                </div>
                <a href="{{ route('transaksi.show', $rm->transaksi) }}" class="btn btn-dsm-outline btn-sm w-100 mt-3">Lihat Detail Transaksi</a>
            @else
                <div class="text-muted small">Belum ada transaksi terhubung.</div>
            @endif
        </div>
    </div>
</div>
@endsection
