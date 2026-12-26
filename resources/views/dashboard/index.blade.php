@extends('layouts.app')
@section('title', 'Dashboard')
@section('page-title', 'Dashboard Klinik DSM')
@section('page-subtitle', 'Ringkasan pemasukan, status pembayaran, tunggakan, dan operasional klinik')

@section('topbar-actions')
    @if(in_array(auth()->user()->role, ['admin', 'kasir']))
    <a href="{{ route('transaksi.index') }}" class="btn btn-dsm btn-sm px-3">
        <i class="bi bi-plus-circle me-1"></i> Buka Kasir
    </a>
    @endif
@endsection

@section('content')
<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
        <div class="dsm-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="text-muted small fw-medium">Pemasukan Hari Ini</span>
                <span class="pos-item-icon icon-konsultasi"><i class="bi bi-cash-coin"></i></span>
            </div>
            <div class="fs-4 fw-bold">Rp {{ number_format($pemasukanHariIni, 0, ',', '.') }}</div>
            <div class="small text-muted mt-1">{{ $transaksiLunasHariIni }} dari {{ $transaksiHariIni }} transaksi hari ini lunas</div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="dsm-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="text-muted small fw-medium">Pemasukan Bulan Ini</span>
                <span class="pos-item-icon icon-tindakan"><i class="bi bi-graph-up-arrow"></i></span>
            </div>
            <div class="fs-4 fw-bold">Rp {{ number_format($pemasukanBulanIni, 0, ',', '.') }}</div>
            <div class="small text-muted mt-1">Periode {{ now()->translatedFormat('F Y') }}</div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="dsm-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="text-muted small fw-medium">Total Tunggakan Pasien</span>
                <span class="pos-item-icon icon-sks"><i class="bi bi-exclamation-circle"></i></span>
            </div>
            <div class="fs-4 fw-bold text-danger">Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</div>
            <div class="small text-muted mt-1">{{ $menungguCount }} tagihan belum lunas</div>
        </div>
    </div>
    <div class="col-md-6 col-xl-3">
        <div class="dsm-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <span class="text-muted small fw-medium">Pasien Terdaftar</span>
                <span class="pos-item-icon icon-obat"><i class="bi bi-people"></i></span>
            </div>
            <div class="fs-4 fw-bold">{{ $totalPasien }}</div>
            <div class="small text-muted mt-1">{{ $sksMenunggu }} SKS menunggu validasi</div>
        </div>
    </div>
</div>

<div class="row g-3 mb-4">
    <div class="col-lg-8">
        <div class="dsm-card p-3 h-100">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <div>
                    <div class="fw-bold">Tren Pemasukan 7 Hari Terakhir</div>
                    <div class="text-muted small">Akumulasi pembayaran terverifikasi (tunai &amp; non-tunai)</div>
                </div>
                <a href="{{ route('laporan.index') }}" class="btn btn-dsm-outline btn-sm">Lihat Laporan</a>
            </div>
            <div style="height:240px;">
                <canvas id="incomeChart"></canvas>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="dsm-card p-3 h-100">
            <div class="fw-bold mb-1">Status Transaksi</div>
            <div class="text-muted small mb-3">Distribusi seluruh transaksi tersimpan</div>
            <div style="height:175px;">
                <canvas id="statusChart"></canvas>
            </div>
            <div class="mt-3 pt-2 border-top d-flex justify-content-around text-center small">
                <div>
                    <div class="fw-bold text-success">{{ $statusCounts['Lunas'] }}</div>
                    <div class="text-muted">Lunas</div>
                </div>
                <div>
                    <div class="fw-bold text-warning">{{ $statusCounts['Dibayar sebagian'] }}</div>
                    <div class="text-muted">Sebagian</div>
                </div>
                <div>
                    <div class="fw-bold text-secondary">{{ $statusCounts['Menunggu'] }}</div>
                    <div class="text-muted">Menunggu</div>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-8">
        <div class="dsm-card overflow-hidden">
            <div class="p-3 d-flex justify-content-between align-items-center border-bottom">
                <div class="fw-bold">Transaksi Terbaru</div>
                <a href="{{ route('transaksi.riwayat') }}" class="small text-success text-decoration-none fw-semibold">Semua Riwayat &rarr;</a>
            </div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Pasien</th>
                            <th class="text-end">Total</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksiTerbaru as $trx)
                        <tr>
                            <td class="fw-semibold small">{{ $trx->kode_transaksi }}</td>
                            <td>
                                <div class="fw-medium">{{ $trx->pasien?->nama_pasien }}</div>
                                <div class="text-muted small">{{ $trx->pasien?->no_rm }} &bull; {{ $trx->tanggal_transaksi->format('d/m H:i') }}</div>
                            </td>
                            <td class="text-end fw-semibold">Rp {{ number_format($trx->total_biaya, 0, ',', '.') }}</td>
                            <td><span class="dsm-badge {{ $trx->status_badge_class }}">{{ $trx->status_label }}</span></td>
                            <td class="text-end">
                                <a href="{{ route('transaksi.show', $trx) }}" class="btn btn-dsm-outline btn-sm">Detail</a>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">Belum ada transaksi tercatat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="dsm-card p-3 h-100">
            <div class="fw-bold mb-1">Peringatan Stok Obat (&le; 20)</div>
            <div class="text-muted small mb-3">Pemantauan persediaan farmasi klinik</div>
            @forelse($obatMenipis as $obat)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                    <div>
                        <div class="fw-medium small">{{ $obat->nama_layanan }}</div>
                        <div class="text-muted" style="font-size:11.5px">{{ $obat->kode_layanan }}</div>
                    </div>
                    <span class="dsm-badge {{ $obat->stok <= 10 ? 'badge-sks' : 'status-sebagian' }}">Sisa {{ $obat->stok }} {{ $obat->satuan }}</span>
                </div>
            @empty
                <div class="text-muted small py-3 text-center">Semua stok obat berada pada batas aman.</div>
            @endforelse
            @if(auth()->user()->isAdmin())
                <a href="{{ route('layanan.index', ['jenis' => 'obat']) }}" class="btn btn-dsm-outline btn-sm w-100 mt-3">Kelola Stok Obat</a>
            @endif
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
<script>
new Chart(document.getElementById('incomeChart'), {
    type: 'bar',
    data: {
        labels: @json($chartLabels),
        datasets: [{
            label: 'Pemasukan (Rp)',
            data: @json($chartValues),
            backgroundColor: '#0b6e4f',
            borderRadius: 8,
            maxBarThickness: 38
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        plugins: { legend: { display: false } },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { callback: (v) => 'Rp ' + Number(v).toLocaleString('id-ID') }
            },
            x: { grid: { display: false } }
        }
    }
});

new Chart(document.getElementById('statusChart'), {
    type: 'doughnut',
    data: {
        labels: @json(array_keys($statusCounts)),
        datasets: [{
            data: @json(array_values($statusCounts)),
            backgroundColor: ['#0b6e4f', '#f59e0b', '#cbd5d1'],
            borderWidth: 0
        }]
    },
    options: {
        responsive: true,
        maintainAspectRatio: false,
        cutout: '68%',
        plugins: { legend: { display: false } }
    }
});
</script>
@endpush
