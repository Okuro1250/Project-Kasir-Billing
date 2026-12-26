@extends('layouts.app')
@section('title', 'Metode Pembayaran')
@section('page-title', 'Master Metode Pembayaran')
@section('page-subtitle', 'Tunai (operasional utama), Kartu, QRIS, dan Klaim DSM')

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="dsm-card overflow-hidden">
            <table class="table mb-0">
                <thead><tr><th>Metode</th><th>Kode</th><th>Keterangan</th><th>Dipakai</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @foreach($metode as $m)
                    <tr>
                        <td class="fw-medium"><i class="bi {{ $m->icon }} text-success me-1"></i>{{ $m->nama_metode }}</td>
                        <td class="small"><code>{{ $m->kode }}</code></td>
                        <td class="small text-muted">{{ $m->keterangan }}</td>
                        <td class="small">{{ $m->pembayaran_count }}x</td>
                        <td><span class="dsm-badge {{ $m->is_active ? 'status-lunas' : 'status-menunggu' }}">{{ $m->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td class="text-end">
                            <form action="{{ route('metode-pembayaran.update', $m) }}" method="POST" class="d-inline">
                                @csrf @method('PUT')
                                <input type="hidden" name="nama_metode" value="{{ $m->nama_metode }}">
                                <input type="hidden" name="kode" value="{{ $m->kode }}">
                                <input type="hidden" name="icon" value="{{ $m->icon }}">
                                <input type="hidden" name="keterangan" value="{{ $m->keterangan }}">
                                @if(! $m->is_active)<input type="hidden" name="is_active" value="1">@endif
                                <button type="submit" class="btn btn-dsm-outline btn-sm">{{ $m->is_active ? 'Nonaktifkan' : 'Aktifkan' }}</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="dsm-card p-3">
            <h2 class="h6 fw-bold mb-3">Tambah Metode Baru</h2>
            <form action="{{ route('metode-pembayaran.store') }}" method="POST">
                @csrf
                <div class="mb-2"><label class="form-label small fw-semibold">Kode</label><input type="text" name="kode" class="form-control form-control-sm" placeholder="transfer_bank" required></div>
                <div class="mb-2"><label class="form-label small fw-semibold">Nama Metode</label><input type="text" name="nama_metode" class="form-control form-control-sm" placeholder="Transfer Bank" required></div>
                <div class="mb-2"><label class="form-label small fw-semibold">Ikon Bootstrap</label><input type="text" name="icon" value="bi-bank" class="form-control form-control-sm"></div>
                <div class="mb-3"><label class="form-label small fw-semibold">Keterangan</label><input type="text" name="keterangan" class="form-control form-control-sm"></div>
                <button type="submit" class="btn btn-dsm btn-sm w-100">Simpan Metode</button>
            </form>
        </div>
    </div>
</div>
@endsection
