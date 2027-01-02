@extends('layouts.app')

@section('title', 'Detail Transaksi - Kasir Billing')

@section('page-title', 'Detail Transaksi')

@section('content')
    <div class="page-stack">
        <div class="page-heading">
            <div>
                <h2>{{ $transaksi->kode_transaksi }}</h2>
                <p>{{ $transaksi->tanggal_transaksi?->format('d/m/Y H:i') ?? '-' }} · {{ $transaksi->pasien?->nama_pasien ?? 'Pasien' }}</p>
            </div>
            <div class="inline-actions">
                <a class="button button-secondary" href="{{ route('transaksi.riwayat') }}">Riwayat transaksi</a>
                <a class="button button-primary" href="{{ route('transaksi.struk', $transaksi) }}">Lihat kuitansi</a>
            </div>
        </div>

        @if ($transaksi->rekamMedis)
            <div class="alert alert-success">
                RME <a href="{{ route('rekam-medis.show', $transaksi->rekamMedis) }}">{{ $transaksi->rekamMedis->no_kunjungan }}</a>
                · {{ $transaksi->rekamMedis->poli_tujuan }}
            </div>
        @endif

        <div class="summary-grid">
            <div class="summary-card"><span>Subtotal</span><strong>Rp {{ number_format((float) $transaksi->subtotal_biaya, 0, ',', '.') }}</strong></div>
            <div class="summary-card"><span>Diskon</span><strong>Rp {{ number_format((float) $transaksi->nominal_diskon, 0, ',', '.') }}</strong></div>
            <div class="summary-card is-total"><span>Total tagihan</span><strong>Rp {{ number_format((float) $transaksi->total_akhir, 0, ',', '.') }}</strong></div>
            <div class="summary-card"><span>Sisa</span><strong>Rp {{ number_format((float) $transaksi->sisa_tunggakan, 0, ',', '.') }}</strong></div>
        </div>

        <section class="panel">
            <div class="panel-heading">
                <h2>Data pasien</h2>
                <span class="status-badge {{ $transaksi->status_badge_class }}">{{ $transaksi->status_label }}</span>
            </div>
            <div class="record-grid">
                <div class="record-card"><span>Nama</span><strong>{{ $transaksi->pasien?->nama_pasien ?? '-' }}</strong></div>
                <div class="record-card"><span>No. RM</span><strong>{{ $transaksi->pasien?->no_rm ?? '-' }}</strong></div>
                <div class="record-card"><span>Status warga</span><strong>{{ $transaksi->pasien?->status_warga_label ?? '-' }}</strong></div>
                <div class="record-card"><span>Kasir</span><strong>{{ $transaksi->kasir?->name ?? '-' }}</strong></div>
                <div class="record-card"><span>Diskon</span><strong>{{ $transaksi->diskon?->nama_diskon ?? '-' }}</strong></div>
                <div class="record-card"><span>Catatan</span><strong>{{ $transaksi->catatan ?: '-' }}</strong></div>
            </div>
        </section>

        <section class="panel">
            <div class="panel-heading"><h2>Rincian tagihan</h2></div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Item</th><th>Jenis</th><th>Jumlah</th><th>Harga satuan</th><th>Subtotal</th></tr></thead>
                    <tbody>
                        @forelse ($transaksi->detailTransaksi as $detail)
                            <tr>
                                <td>{{ $detail->nama_item }}</td>
                                <td>{{ $detail->jenis_label }}</td>
                                <td>{{ $detail->jumlah }}</td>
                                <td>Rp {{ number_format((float) $detail->harga_satuan, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty-state">Belum ada rincian tagihan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <div class="panel-heading"><h2>Riwayat pembayaran</h2></div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Kode / Waktu</th><th>Metode</th><th>Diterima</th><th>Diterapkan</th><th>Kembalian</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($transaksi->pembayaran as $pembayaran)
                            <tr>
                                <td>{{ $pembayaran->kode_pembayaran }}<br><span class="muted">{{ $pembayaran->tanggal_pembayaran?->format('d/m/Y H:i') ?? '-' }}</span></td>
                                <td>{{ $pembayaran->metodePembayaran?->nama_metode ?? '-' }}</td>
                                <td>Rp {{ number_format((float) $pembayaran->nominal_bayar, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format((float) $pembayaran->nominal_diterapkan, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format((float) $pembayaran->kembalian, 0, ',', '.') }}</td>
                                <td>{{ ucfirst($pembayaran->status_pembayaran) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="empty-state">Belum ada pembayaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
