@extends('layouts.app')
@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi')
@section('page-subtitle', 'Telusuri transaksi lunas, dibayar sebagian, dan belum dibayar')

@section('content')
<div class="dsm-card p-3 mb-3">
    <form method="GET" action="{{ route('transaksi.riwayat') }}" class="row g-2 align-items-end">
        <div class="col-md-4">
            <label class="form-label small text-muted mb-1">Pencarian</label>
            <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Kode TRX, nama, no RM, NIM...">
        </div>
        <div class="col-md-2">
            <label class="form-label small text-muted mb-1">Status</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua status</option>
                <option value="lunas" {{ $status === 'lunas' ? 'selected' : '' }}>Lunas</option>
                <option value="dibayar_sebagian" {{ $status === 'dibayar_sebagian' ? 'selected' : '' }}>Dibayar sebagian</option>
                <option value="belum_dibayar" {{ $status === 'belum_dibayar' ? 'selected' : '' }}>Menunggu bayar</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small text-muted mb-1">Dari Tanggal</label>
            <input type="date" name="dari" value="{{ $dari }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-2">
            <label class="form-label small text-muted mb-1">Sampai Tanggal</label>
            <input type="date" name="sampai" value="{{ $sampai }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-2 d-flex gap-1">
            <button type="submit" class="btn btn-dsm btn-sm flex-grow-1">Filter</button>
            <a href="{{ route('transaksi.riwayat') }}" class="btn btn-dsm-outline btn-sm">Reset</a>
        </div>
    </form>
</div>

<div class="d-flex justify-content-between align-items-center mb-2 small">
    <span class="text-muted">Menampilkan {{ $transaksi->total() }} transaksi</span>
    <span class="fw-semibold text-danger">Total tunggakan aktif: Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</span>
</div>

<div class="dsm-card overflow-hidden">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Kode &amp; Tanggal</th>
                    <th>Pasien</th>
                    <th class="text-end">Total Tagihan</th>
                    <th class="text-end">Dibayar</th>
                    <th class="text-end">Tunggakan</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($transaksi as $trx)
                <tr>
                    <td>
                        <div class="fw-semibold small">{{ $trx->kode_transaksi }}</div>
                        <div class="text-muted" style="font-size:11.5px">{{ $trx->tanggal_transaksi->format('d/m/Y H:i') }}</div>
                    </td>
                    <td>
                        <div class="fw-medium">{{ $trx->pasien?->nama_pasien }}</div>
                        <div class="text-muted small">{{ $trx->pasien?->no_rm }}</div>
                    </td>
                    <td class="text-end">Rp {{ number_format($trx->total_biaya, 0, ',', '.') }}</td>
                    <td class="text-end text-success">Rp {{ number_format($trx->total_dibayar, 0, ',', '.') }}</td>
                    <td class="text-end {{ $trx->sisa_tunggakan > 0 ? 'text-danger fw-semibold' : 'text-muted' }}">
                        Rp {{ number_format($trx->sisa_tunggakan, 0, ',', '.') }}
                    </td>
                    <td><span class="dsm-badge {{ $trx->status_badge_class }}">{{ $trx->status_label }}</span></td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('transaksi.show', $trx) }}" class="btn btn-dsm-outline btn-sm">Detail</a>
                        <a href="{{ route('transaksi.struk', $trx) }}" target="_blank" class="btn btn-dsm-outline btn-sm" title="Cetak Struk"><i class="bi bi-printer"></i></a>
                        @if($trx->status_pembayaran !== 'lunas' && in_array(auth()->user()->role, ['admin', 'kasir']))
                            <a href="{{ route('transaksi.index', ['selected' => $trx->id]) }}" class="btn btn-dsm btn-sm">Bayar</a>
                        @endif
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Tidak ada transaksi ditemukan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($transaksi->hasPages())
        <div class="p-3 border-top">{{ $transaksi->links() }}</div>
    @endif
</div>
@endsection
