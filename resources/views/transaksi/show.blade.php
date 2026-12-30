@extends('layouts.app')

@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi')

@section('content')
    <section class="content-card">
        <h2>{{ $transaksi->kode_transaksi }}</h2>
        <p>Pasien: {{ $transaksi->pasien?->nama_pasien ?? '-' }} ({{ $transaksi->pasien?->no_rm ?? '-' }})</p>
        <p>Kasir: {{ $transaksi->kasir?->name ?? '-' }}</p>
        <p>Status: {{ $transaksi->status_label }}</p>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Item</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th></tr></thead>
                <tbody>
                    @foreach ($transaksi->detailTransaksi as $detail)
                        <tr><td>{{ $detail->nama_item }}</td><td>{{ $detail->jumlah }}</td><td>Rp {{ number_format((float) $detail->harga_satuan, 0, ',', '.') }}</td><td>Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <p>Subtotal: Rp {{ number_format((float) $transaksi->subtotal_biaya, 0, ',', '.') }}</p>
        <p>Diskon: Rp {{ number_format((float) $transaksi->nominal_diskon, 0, ',', '.') }}</p>
        <p>Total: Rp {{ number_format((float) $transaksi->total_biaya, 0, ',', '.') }}</p>
        <p>Dibayar: Rp {{ number_format((float) $transaksi->total_dibayar, 0, ',', '.') }}</p>
        <p>Sisa: Rp {{ number_format((float) $transaksi->sisa_tunggakan, 0, ',', '.') }}</p>
        <h3>Pembayaran</h3>
        @forelse ($transaksi->pembayaran as $pembayaran)
            <p>{{ $pembayaran->kode_pembayaran }} — {{ $pembayaran->metodePembayaran?->nama_metode }} — Rp {{ number_format((float) $pembayaran->nominal_diterapkan, 0, ',', '.') }} ({{ $pembayaran->status_pembayaran }})</p>
        @empty
            <p>Belum ada pembayaran.</p>
        @endforelse
        <a class="button" href="{{ route('transaksi.struk', $transaksi) }}">Cetak struk</a>
    </section>
@endsection
