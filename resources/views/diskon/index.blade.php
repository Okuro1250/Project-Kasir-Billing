@extends('layouts.app')
@section('title', 'Diskon DSM')
@section('page-title', 'Diskon &amp; Kategori Potongan Harga')
@section('page-subtitle', 'Pengaturan kebijakan potongan DSM UNISA (UC-15)')

@section('topbar-actions')
    <a href="{{ route('diskon.create') }}" class="btn btn-dsm btn-sm px-3"><i class="bi bi-plus-lg me-1"></i> Tambah Diskon</a>
@endsection

@section('content')
<div class="dsm-card overflow-hidden">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr><th>Nama Diskon</th><th>Kategori &amp; Nilai</th><th>Target</th><th>Berlaku SKS?</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
                @forelse($diskon as $d)
                <tr>
                    <td><div class="fw-medium">{{ $d->nama_diskon }}</div><div class="text-muted small">{{ $d->keterangan }}</div></td>
                    <td><span class="fw-semibold">{{ $d->label_nilai }}</span> <span class="text-muted small">({{ $d->kategori_diskon }})</span></td>
                    <td class="small">{{ $d->target_warga ?: 'Semua' }}</td>
                    <td><span class="dsm-badge {{ $d->berlaku_untuk_sks ? 'status-sebagian' : 'badge-dsm' }}">{{ $d->berlaku_untuk_sks ? 'Ya' : 'Tidak (SKS tetap bayar)' }}</span></td>
                    <td><span class="dsm-badge {{ $d->status_diskon === 'aktif' ? 'status-lunas' : 'status-menunggu' }}">{{ ucfirst($d->status_diskon) }}</span></td>
                    <td class="text-end"><a href="{{ route('diskon.edit', $d) }}" class="btn btn-dsm-outline btn-sm">Edit</a></td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada aturan diskon.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($diskon->hasPages())<div class="p-3 border-top">{{ $diskon->links() }}</div>@endif
</div>
@endsection
