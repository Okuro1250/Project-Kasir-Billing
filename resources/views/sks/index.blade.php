@extends('layouts.app')
@section('title', 'Surat Keterangan Sehat')
@section('page-title', 'Surat Keterangan Sehat (SKS)')
@section('page-subtitle', 'Layanan berbayar SKS — validasi dokter & cetak resmi (FR-08, FR-09)')

@section('topbar-actions')
    @if(in_array(auth()->user()->role, ['admin', 'petugas_klinik']))
        <a href="{{ route('sks.create') }}" class="btn btn-dsm btn-sm px-3"><i class="bi bi-plus-lg me-1"></i> Terbitkan SKS</a>
    @endif
@endsection

@section('content')
<div class="dsm-card p-3 mb-3">
    <form method="GET" action="{{ route('sks.index') }}" class="row g-2">
        <div class="col-md-6"><input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Cari nomor surat, nama pasien, no RM..."></div>
        <div class="col-md-3">
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua status</option>
                <option value="tervalidasi" {{ $status === 'tervalidasi' ? 'selected' : '' }}>Tervalidasi</option>
                <option value="menunggu" {{ $status === 'menunggu' ? 'selected' : '' }}>Menunggu</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-1">
            <button type="submit" class="btn btn-dsm btn-sm flex-grow-1">Filter</button>
            <a href="{{ route('sks.index') }}" class="btn btn-dsm-outline btn-sm">Reset</a>
        </div>
    </form>
</div>

<div class="dsm-card overflow-hidden">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Nomor Surat</th>
                    <th>Pasien</th>
                    <th>Keperluan</th>
                    <th>Status Validasi</th>
                    <th>Pembayaran</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($sksList as $sks)
                <tr>
                    <td>
                        <div class="fw-semibold small">{{ $sks->nomor_surat }}</div>
                        <div class="text-muted" style="font-size:11.5px">{{ $sks->tanggal_terbit->format('d/m/Y') }}</div>
                    </td>
                    <td>
                        <div class="fw-medium">{{ $sks->pasien?->nama_pasien }}</div>
                        <div class="text-muted small">{{ $sks->pasien?->no_rm }}</div>
                    </td>
                    <td class="small">{{ $sks->keperluan }}</td>
                    <td><span class="dsm-badge {{ $sks->status_validasi === 'tervalidasi' ? 'status-lunas' : 'status-sebagian' }}">{{ ucfirst($sks->status_validasi) }}</span></td>
                    <td>
                        @if($sks->transaksi)
                            <span class="dsm-badge {{ $sks->transaksi->status_badge_class }}">{{ $sks->transaksi->status_label }}</span>
                        @else
                            <span class="text-muted small">Tanpa link TRX</span>
                        @endif
                    </td>
                    <td class="text-end text-nowrap">
                        @if($sks->status_validasi === 'menunggu' && in_array(auth()->user()->role, ['admin', 'petugas_klinik']))
                            <form action="{{ route('sks.validasi', $sks) }}" method="POST" class="d-inline">
                                @csrf @method('PATCH')
                                <button type="submit" class="btn btn-dsm btn-sm">Validasi</button>
                            </form>
                        @endif
                        <a href="{{ route('sks.cetak', $sks) }}" target="_blank" class="btn btn-dsm-outline btn-sm"><i class="bi bi-printer me-1"></i>Cetak</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data SKS.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($sksList->hasPages())<div class="p-3 border-top">{{ $sksList->links() }}</div>@endif
</div>
@endsection
