@extends('layouts.app')

@section('title', 'Detail RME - Kasir Billing')

@section('page-title', 'Detail Rekam Medis')

@section('content')
    <div class="page-stack">
        <div class="page-heading">
            <div>
                <h2>{{ $rm->no_kunjungan }}</h2>
                <p>{{ $rm->tanggal_periksa?->format('d/m/Y H:i') ?? '-' }} · {{ $rm->poli_tujuan }}</p>
            </div>
            <a class="button button-secondary" href="{{ route('rekam-medis.index') }}">Kembali ke antrean</a>
        </div>

        <section class="panel page-stack">
            <div class="panel-heading"><h2>Data pasien</h2></div>
            <div class="record-grid">
                <div class="record-card"><span>Nama pasien</span><strong>{{ $rm->pasien?->nama_pasien ?? '-' }}</strong></div>
                <div class="record-card"><span>No. Rekam Medis</span><strong>{{ $rm->pasien?->no_rm ?? '-' }}</strong></div>
                <div class="record-card"><span>NIM / KTM</span><strong>{{ $rm->pasien?->nim_ktm ?: '-' }}</strong></div>
                <div class="record-card"><span>Petugas klinik</span><strong>{{ $rm->petugas?->name ?? '-' }}</strong></div>
                <div class="record-card"><span>Poli tujuan</span><strong>{{ $rm->poli_tujuan }}</strong></div>
                <div class="record-card"><span>Verifikasi diskon</span><strong>{{ $rm->status_verifikasi_diskon ? 'Terverifikasi' : 'Tidak' }}</strong></div>
            </div>
        </section>

        <section class="panel page-stack">
            <div class="panel-heading"><h2>Ringkasan pemeriksaan</h2></div>
            <div class="record-grid">
                <div class="record-card"><span>Keluhan</span><strong>{{ $rm->keluhan ?: 'Tidak ada keluhan' }}</strong></div>
                <div class="record-card"><span>Hasil pemeriksaan</span><strong>{{ $rm->hasil_pemeriksaan }}</strong></div>
                <div class="record-card"><span>Catatan pelayanan</span><strong>{{ $rm->catatan_pelayanan ?: '-' }}</strong></div>
                <div class="record-card"><span>Berat badan</span><strong>{{ $rm->berat_badan ?: '-' }}</strong></div>
                <div class="record-card"><span>Tinggi badan</span><strong>{{ $rm->tinggi_badan ?: '-' }}</strong></div>
                <div class="record-card"><span>Tekanan darah / golongan darah</span><strong>{{ $rm->tekanan_darah ?: '-' }} / {{ $rm->golongan_darah ?: '-' }}</strong></div>
            </div>
        </section>

        @if ($rm->transaksi)
            <section class="panel page-stack">
                <div class="panel-heading">
                    <h2>Tagihan pasien</h2>
                    @if (in_array(auth()->user()->role, ['admin', 'kasir'], true))
                        <a class="button button-primary" href="{{ route('transaksi.index', ['selected' => $rm->transaksi->id]) }}">Buka tagihan</a>
                    @endif
                </div>
                <div class="summary-grid">
                    <div class="summary-card"><span>Kode transaksi</span><strong>{{ $rm->transaksi->kode_transaksi }}</strong></div>
                    <div class="summary-card is-total"><span>Total tagihan</span><strong>Rp {{ number_format((float) $rm->transaksi->total_akhir, 0, ',', '.') }}</strong></div>
                    <div class="summary-card"><span>Sudah dibayar</span><strong>Rp {{ number_format((float) $rm->transaksi->total_dibayar, 0, ',', '.') }}</strong></div>
                    <div class="summary-card"><span>Status</span><strong>{{ $rm->transaksi->status_label }}</strong></div>
                </div>
                <div class="table-wrap">
                    <table class="data-table">
                        <thead><tr><th>Item</th><th>Jenis</th><th>Jumlah</th><th>Subtotal</th></tr></thead>
                        <tbody>
                            @forelse ($rm->transaksi->detailTransaksi as $detail)
                                <tr><td>{{ $detail->nama_item }}</td><td>{{ $detail->jenis_label }}</td><td>{{ $detail->jumlah }}</td><td>Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}</td></tr>
                            @empty
                                <tr><td colspan="4" class="empty-state">Belum ada item tagihan.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        @else
            <div class="alert alert-error">RME ini belum memiliki tagihan. Buat tagihan pasien dari menu Tagihan Pasien.</div>
        @endif

        @if ($rm->suratKeteranganSehat)
            <section class="panel">
                <div class="panel-heading"><h2>Surat Keterangan Sehat</h2></div>
                <p><strong>{{ $rm->suratKeteranganSehat->nomor_surat }}</strong> · {{ $rm->suratKeteranganSehat->keperluan }}</p>
                <p>Status: {{ ucfirst($rm->suratKeteranganSehat->status_validasi) }}</p>
            </section>
        @endif
    </div>
@endsection
