@extends('layouts.print')
@section('title', 'Laporan Keuangan Klinik DSM')

@section('content')
<div class="print-paper">
    <div class="text-center border-bottom pb-2 mb-3">
        <div class="fw-bold fs-5">LAPORAN KEUANGAN &amp; TRANSAKSI KLINIK DSM UNISA</div>
        <div class="small text-muted">Periode: {{ $dari }} s.d. {{ $sampai }} &bull; Dicetak: {{ now()->translatedFormat('d F Y H:i') }}</div>
    </div>

    <div class="row g-2 mb-3 small text-center">
        <div class="col-3"><div class="border rounded p-2"><div class="text-muted">Pemasukan</div><strong>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</strong></div></div>
        <div class="col-3"><div class="border rounded p-2"><div class="text-muted">Total Tagihan</div><strong>Rp {{ number_format($totalTagihan, 0, ',', '.') }}</strong></div></div>
        <div class="col-3"><div class="border rounded p-2"><div class="text-muted">Diskon DSM</div><strong>Rp {{ number_format($totalDiskon, 0, ',', '.') }}</strong></div></div>
        <div class="col-3"><div class="border rounded p-2"><div class="text-muted">Tunggakan</div><strong>Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</strong></div></div>
    </div>

    <table class="table table-bordered table-sm small mb-4">
        <thead class="table-light">
            <tr><th>Kode</th><th>Tanggal</th><th>Pasien</th><th class="text-end">Diskon</th><th class="text-end">Total</th><th class="text-end">Dibayar</th><th class="text-end">Tunggakan</th><th>Status</th></tr>
        </thead>
        <tbody>
            @forelse($transaksi as $trx)
            <tr>
                <td>{{ $trx->kode_transaksi }}</td>
                <td>{{ $trx->tanggal_transaksi->format('d/m/Y') }}</td>
                <td>{{ $trx->pasien?->nama_pasien }}</td>
                <td class="text-end">{{ number_format($trx->nominal_diskon, 0, ',', '.') }}</td>
                <td class="text-end">{{ number_format($trx->total_biaya, 0, ',', '.') }}</td>
                <td class="text-end">{{ number_format($trx->total_dibayar, 0, ',', '.') }}</td>
                <td class="text-end">{{ number_format($trx->sisa_tunggakan, 0, ',', '.') }}</td>
                <td>{{ $trx->status_label }}</td>
            </tr>
            @empty
            <tr><td colspan="8" class="text-center text-muted py-3">Tidak ada data.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="d-flex justify-content-end small mt-4">
        <div class="text-center" style="width:220px;">
            <div>Yogyakarta, {{ now()->translatedFormat('d F Y') }}</div>
            <div>Pengelola / Admin Kasir DSM,</div>
            <div style="height:56px;"></div>
            <div class="fw-bold text-decoration-underline">{{ auth()->user()->name }}</div>
        </div>
    </div>
</div>
@endsection
