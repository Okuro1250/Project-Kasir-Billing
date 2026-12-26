@extends('layouts.app')
@section('title', 'Laporan')
@section('page-title', 'Laporan Keuangan &amp; Operasional')
@section('page-subtitle', 'Rekap harian, mingguan, bulanan, triwulan, tunggakan, dan keluar-masuk obat')

@section('topbar-actions')
    <a href="{{ route('laporan.export', request()->query()) }}" class="btn btn-dsm-outline btn-sm">
        <i class="bi bi-file-earmark-spreadsheet me-1"></i> Ekspor CSV
    </a>
    <a href="{{ route('laporan.cetak', request()->query()) }}" target="_blank" class="btn btn-dsm btn-sm">
        <i class="bi bi-printer me-1"></i> Cetak / PDF
    </a>
@endsection

@section('content')
<div class="dsm-card p-3 mb-3">
    <form method="GET" action="{{ route('laporan.index') }}" class="row g-2 align-items-end">
        <div class="col-md-2">
            <label class="form-label small text-muted mb-1">Periode</label>
            <select name="periode" class="form-select form-select-sm">
                <option value="harian" {{ $periode === 'harian' ? 'selected' : '' }}>Harian</option>
                <option value="mingguan" {{ $periode === 'mingguan' ? 'selected' : '' }}>Mingguan</option>
                <option value="bulanan" {{ $periode === 'bulanan' ? 'selected' : '' }}>Bulanan</option>
                <option value="triwulan" {{ $periode === 'triwulan' ? 'selected' : '' }}>Triwulan (3 Bln)</option>
                <option value="custom" {{ $periode === 'custom' ? 'selected' : '' }}>Custom</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small text-muted mb-1">Dari</label>
            <input type="date" name="dari" value="{{ $dari }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-2">
            <label class="form-label small text-muted mb-1">Sampai</label>
            <input type="date" name="sampai" value="{{ $sampai }}" class="form-control form-control-sm">
        </div>
        <div class="col-md-2">
            <label class="form-label small text-muted mb-1">Metode</label>
            <select name="metode_id" class="form-select form-select-sm">
                <option value="">Semua metode</option>
                @foreach($metodeList as $m)
                    <option value="{{ $m->id }}" {{ (string) $metodeId === (string) $m->id ? 'selected' : '' }}>{{ $m->nama_metode }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small text-muted mb-1">Jenis Item</label>
            <select name="jenis_layanan" class="form-select form-select-sm">
                <option value="">Semua jenis</option>
                <option value="konsultasi" {{ $jenisLayanan === 'konsultasi' ? 'selected' : '' }}>Konsultasi</option>
                <option value="tindakan" {{ $jenisLayanan === 'tindakan' ? 'selected' : '' }}>Tindakan</option>
                <option value="obat" {{ $jenisLayanan === 'obat' ? 'selected' : '' }}>Obat</option>
                <option value="sks" {{ $jenisLayanan === 'sks' ? 'selected' : '' }}>SKS</option>
            </select>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-dsm btn-sm w-100">Tampilkan</button>
        </div>
    </form>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-3"><div class="dsm-card p-3"><div class="small text-muted">Pemasukan Terverifikasi</div><div class="fs-5 fw-bold text-success">Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</div></div></div>
    <div class="col-md-3"><div class="dsm-card p-3"><div class="small text-muted">Total Tagihan</div><div class="fs-5 fw-bold">Rp {{ number_format($totalTagihan, 0, ',', '.') }}</div></div></div>
    <div class="col-md-3"><div class="dsm-card p-3"><div class="small text-muted">Subsidi / Diskon DSM</div><div class="fs-5 fw-bold text-primary">Rp {{ number_format($totalDiskon, 0, ',', '.') }}</div></div></div>
    <div class="col-md-3"><div class="dsm-card p-3"><div class="small text-muted">Total Tunggakan</div><div class="fs-5 fw-bold text-danger">Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</div></div></div>
</div>

<div class="row g-3 mb-3">
    <div class="col-md-6">
        <div class="dsm-card p-3 h-100">
            <div class="fw-bold mb-2 small">Rekap per Metode Pembayaran</div>
            <table class="table table-sm mb-0 small">
                <thead><tr><th>Metode</th><th class="text-center">Tx</th><th class="text-end">Total</th></tr></thead>
                <tbody>
                    @forelse($rekapMetode as $nama => $row)
                    <tr><td>{{ $nama }}</td><td class="text-center">{{ $row['jumlah'] }}</td><td class="text-end fw-semibold">Rp {{ number_format($row['total'], 0, ',', '.') }}</td></tr>
                    @empty
                    <tr><td colspan="3" class="text-muted text-center py-2">Belum ada pembayaran pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-md-6">
        <div class="dsm-card p-3 h-100">
            <div class="fw-bold mb-2 small">Rekap per Jenis Layanan / SKS</div>
            <table class="table table-sm mb-0 small">
                <thead><tr><th>Kategori</th><th class="text-center">Qty</th><th class="text-end">Subtotal Bruto</th></tr></thead>
                <tbody>
                    @forelse($rekapJenis as $kat => $row)
                    <tr><td>{{ $kat }}</td><td class="text-center">{{ $row['qty'] }}</td><td class="text-end fw-semibold">Rp {{ number_format($row['subtotal'], 0, ',', '.') }}</td></tr>
                    @empty
                    <tr><td colspan="3" class="text-muted text-center py-2">Belum ada item pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div class="dsm-card overflow-hidden mb-3">
    <div class="p-3 border-bottom fw-bold">Daftar Transaksi ({{ $dari }} s.d. {{ $sampai }})</div>
    <div class="table-responsive">
        <table class="table mb-0 small">
            <thead>
                <tr><th>Kode</th><th>Tanggal</th><th>Pasien</th><th class="text-end">Diskon</th><th class="text-end">Total</th><th class="text-end">Dibayar</th><th class="text-end">Tunggakan</th><th>Status</th></tr>
            </thead>
            <tbody>
                @forelse($transaksi as $trx)
                <tr>
                    <td class="fw-semibold">{{ $trx->kode_transaksi }}</td>
                    <td>{{ $trx->tanggal_transaksi->format('d/m/Y H:i') }}</td>
                    <td>{{ $trx->pasien?->nama_pasien }}</td>
                    <td class="text-end text-success">Rp {{ number_format($trx->nominal_diskon, 0, ',', '.') }}</td>
                    <td class="text-end fw-semibold">Rp {{ number_format($trx->total_biaya, 0, ',', '.') }}</td>
                    <td class="text-end">Rp {{ number_format($trx->total_dibayar, 0, ',', '.') }}</td>
                    <td class="text-end {{ $trx->sisa_tunggakan > 0 ? 'text-danger fw-semibold' : '' }}">Rp {{ number_format($trx->sisa_tunggakan, 0, ',', '.') }}</td>
                    <td><span class="dsm-badge {{ $trx->status_badge_class }}">{{ $trx->status_label }}</span></td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-muted py-4">Tidak ada transaksi pada periode ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<div class="row g-3">
    <div class="col-lg-5">
        <div class="dsm-card overflow-hidden h-100">
            <div class="p-3 border-bottom fw-bold small">Stok Obat Saat Ini</div>
            <table class="table table-sm mb-0 small">
                <thead><tr><th>Obat</th><th class="text-end">Sisa Stok</th></tr></thead>
                <tbody>
                    @foreach($obatList as $o)
                    <tr><td>{{ $o->nama_layanan }}</td><td class="text-end"><span class="dsm-badge {{ $o->stok <= 20 ? 'status-sebagian' : 'status-lunas' }}">{{ $o->stok }} {{ $o->satuan }}</span></td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-7">
        <div class="dsm-card overflow-hidden h-100">
            <div class="p-3 border-bottom fw-bold small">Mutasi Keluar-Masuk Obat Periode Ini</div>
            <table class="table table-sm mb-0 small">
                <thead><tr><th>Tanggal</th><th>Obat</th><th>Tipe</th><th class="text-center">Qty</th><th>Keterangan</th></tr></thead>
                <tbody>
                    @forelse($obatLogs as $lg)
                    <tr>
                        <td>{{ $lg->tanggal->format('d/m H:i') }}</td>
                        <td>{{ $lg->layanan?->nama_layanan }}</td>
                        <td><span class="dsm-badge {{ $lg->tipe === 'masuk' ? 'status-lunas' : 'badge-sks' }}">{{ ucfirst($lg->tipe) }}</span></td>
                        <td class="text-center">{{ $lg->jumlah }}</td>
                        <td class="text-muted">{{ $lg->keterangan }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="5" class="text-center text-muted py-3">Belum ada mutasi obat pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
