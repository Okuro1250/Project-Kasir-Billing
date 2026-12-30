@extends('layouts.app')

@section('title', 'Dashboard Klinik')
@section('page-title', 'Dashboard Klinik')

@section('content')
    <section class="metric-grid">
        <div class="metric">Pemasukan hari ini<strong>Rp {{ number_format($pemasukanHariIni, 0, ',', '.') }}</strong></div>
        <div class="metric">Pemasukan bulan ini<strong>Rp {{ number_format($pemasukanBulanIni, 0, ',', '.') }}</strong></div>
        <div class="metric">Transaksi hari ini<strong>{{ $transaksiHariIni }}</strong></div>
        <div class="metric">Antrean pembayaran<strong>{{ $menungguCount }}</strong></div>
        <div class="metric">Tunggakan<strong>Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</strong></div>
        <div class="metric">Pasien terdaftar<strong>{{ $totalPasien }}</strong></div>
    </section>

    <section class="content-card">
        <h2>Ringkasan status transaksi</h2>
        <ul>
            @foreach ($statusCounts as $status => $jumlah)
                <li>{{ $status }}: {{ $jumlah }}</li>
            @endforeach
        </ul>
        <p>Surat menunggu validasi: {{ $sksMenunggu }}</p>
        <h3>Obat dengan stok menipis</h3>
        @forelse ($obatMenipis as $obat)
            <p>{{ $obat->nama_layanan }} — stok {{ $obat->stok }}</p>
        @empty
            <p>Tidak ada stok obat yang menipis.</p>
        @endforelse
    </section>

    <section class="content-card">
        <h2>Transaksi terbaru</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Kode</th><th>Pasien</th><th>Kasir</th><th>Status</th><th>Total</th></tr></thead>
                <tbody>
                    @forelse ($transaksiTerbaru as $transaksi)
                        <tr>
                            <td><a href="{{ route('transaksi.show', $transaksi) }}">{{ $transaksi->kode_transaksi }}</a></td>
                            <td>{{ $transaksi->pasien?->nama_pasien ?? '-' }}</td>
                            <td>{{ $transaksi->kasir?->name ?? '-' }}</td>
                            <td>{{ $transaksi->status_label }}</td>
                            <td>Rp {{ number_format((float) $transaksi->total_biaya, 0, ',', '.') }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
