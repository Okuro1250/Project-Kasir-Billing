@extends('layouts.app')

@section('title', 'Kuitansi Pembayaran - Kasir Billing')

@section('page-title', 'Kuitansi Pembayaran')

@section('content')
    <div class="page-stack">
        <div class="page-heading">
            <div><h2>Kuitansi {{ $transaksi->kode_transaksi }}</h2><p>Klinik UNISA · {{ $transaksi->tanggal_transaksi?->format('d/m/Y H:i') ?? '-' }}</p></div>
            <div class="inline-actions">
                <a class="button button-secondary" href="{{ route('transaksi.show', $transaksi) }}">Kembali ke detail</a>
                <button class="button button-primary" type="button" onclick="window.print()">Cetak kuitansi</button>
            </div>
        </div>
        <section class="panel page-stack">
            <div class="record-grid">
                <div class="record-card"><span>Pasien</span><strong>{{ $transaksi->pasien?->nama_pasien ?? '-' }}</strong></div>
                <div class="record-card"><span>No. RM</span><strong>{{ $transaksi->pasien?->no_rm ?? '-' }}</strong></div>
                <div class="record-card"><span>Status pembayaran</span><strong>{{ $transaksi->status_label }}</strong></div>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Item</th><th>Jumlah</th><th>Subtotal</th></tr></thead>
                    <tbody>
                        @foreach ($transaksi->detailTransaksi as $detail)
                            <tr><td>{{ $detail->nama_item }}</td><td>{{ $detail->jumlah }}</td><td>Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}</td></tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            <div class="summary-grid">
                <div class="summary-card"><span>Subtotal biaya</span><strong>Rp {{ number_format((float) $transaksi->subtotal_biaya, 0, ',', '.') }}</strong></div>
                <div class="summary-card"><span>Diskon</span><strong>Rp {{ number_format((float) $transaksi->nominal_diskon, 0, ',', '.') }}</strong></div>
                <div class="summary-card is-total"><span>Total tagihan</span><strong>Rp {{ number_format((float) $transaksi->total_akhir, 0, ',', '.') }}</strong></div>
                <div class="summary-card"><span>Sisa tagihan</span><strong>Rp {{ number_format((float) $transaksi->sisa_tunggakan, 0, ',', '.') }}</strong></div>
            </div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Waktu</th><th>Metode</th><th>Dibayar</th><th>Kembalian</th><th>Status</th></tr></thead>
                    <tbody>
                        @forelse ($transaksi->pembayaran as $pembayaran)
                            <tr>
                                <td>{{ $pembayaran->tanggal_pembayaran?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td>{{ $pembayaran->metodePembayaran?->nama_metode ?? '-' }}</td>
                                <td>Rp {{ number_format((float) $pembayaran->nominal_diterapkan, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format((float) $pembayaran->kembalian, 0, ',', '.') }}</td>
                                <td>{{ ucfirst($pembayaran->status_pembayaran) }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty-state">Belum ada pembayaran berhasil.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>

    <style>
        @media print {
            .sidebar, .topbar, .page-heading .inline-actions { display: none !important; }
            main { padding: 0 !important; }
            .panel { border: 0; box-shadow: none; }
        }
    </style>
@endsection
