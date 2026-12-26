@extends('layouts.app')
@section('title', 'Rekam Medis Ringkas')
@section('page-title', 'Rekam Medis Elektronik (RME Ringkas)')
@section('page-subtitle', 'Catatan pelayanan medis yang diteruskan ke antrean kasir (UC-01)')

@section('topbar-actions')
    @if(in_array(auth()->user()->role, ['admin', 'petugas_klinik']))
        <a href="{{ route('rekam-medis.create') }}" class="btn btn-dsm btn-sm px-3"><i class="bi bi-plus-lg me-1"></i> Input Pemeriksaan</a>
    @endif
@endsection

@section('content')
<div class="dsm-card p-3 mb-3">
    <form method="GET" action="{{ route('rekam-medis.index') }}" class="d-flex gap-2">
        <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Cari no kunjungan, nama pasien, no RM, NIM...">
        <button type="submit" class="btn btn-dsm btn-sm px-3">Cari</button>
    </form>
</div>

<div class="dsm-card overflow-hidden">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>No. Kunjungan</th>
                    <th>Pasien</th>
                    <th>Hasil / TTV</th>
                    <th>Diskon DSM</th>
                    <th>Tagihan Kasir</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($records as $rm)
                <tr>
                    <td>
                        <div class="fw-semibold small">{{ $rm->no_kunjungan }}</div>
                        <div class="text-muted" style="font-size:11.5px">{{ $rm->tanggal_periksa->format('d/m/Y H:i') }}</div>
                    </td>
                    <td>
                        <div class="fw-medium">{{ $rm->pasien?->nama_pasien }}</div>
                        <div class="text-muted small">{{ $rm->pasien?->no_rm }} &bull; {{ $rm->poli_tujuan }}</div>
                    </td>
                    <td class="small">
                        <div>{{ $rm->hasil_pemeriksaan }}</div>
                        <div class="text-muted">TD: {{ $rm->tekanan_darah ?: '-' }} | BB: {{ $rm->berat_badan ?: '-' }}</div>
                    </td>
                    <td>
                        @if($rm->status_verifikasi_diskon)
                            <span class="dsm-badge badge-dsm">Terverifikasi</span>
                        @else
                            <span class="dsm-badge status-menunggu">Tarif Normal</span>
                        @endif
                    </td>
                    <td>
                        @if($rm->transaksi)
                            <span class="dsm-badge {{ $rm->transaksi->status_badge_class }}">{{ $rm->transaksi->status_label }}</span>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    <td class="text-end">
                        <a href="{{ route('rekam-medis.show', $rm) }}" class="btn btn-dsm-outline btn-sm">Detail</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data rekam medis ringkas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($records->hasPages())<div class="p-3 border-top">{{ $records->links() }}</div>@endif
</div>
@endsection
