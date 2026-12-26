@extends('layouts.app')
@section('title', 'Layanan & Obat')
@section('page-title', 'Master Tarif Layanan, Tindakan, Obat & SKS')
@section('page-subtitle', 'Kelola tarif dan pantau stok keluar-masuk obat (UC-14)')

@section('topbar-actions')
    <a href="{{ route('layanan.create') }}" class="btn btn-dsm btn-sm px-3"><i class="bi bi-plus-lg me-1"></i> Tambah Item</a>
@endsection

@section('content')
<div class="dsm-card p-3 mb-3">
    <form method="GET" action="{{ route('layanan.index') }}" class="row g-2">
        <div class="col-md-6"><input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Cari kode atau nama layanan/obat..."></div>
        <div class="col-md-3">
            <select name="jenis" class="form-select form-select-sm">
                <option value="">Semua kategori</option>
                <option value="konsultasi" {{ $jenis === 'konsultasi' ? 'selected' : '' }}>Konsultasi</option>
                <option value="tindakan" {{ $jenis === 'tindakan' ? 'selected' : '' }}>Tindakan Medis</option>
                <option value="obat" {{ $jenis === 'obat' ? 'selected' : '' }}>Obat</option>
                <option value="sks" {{ $jenis === 'sks' ? 'selected' : '' }}>SKS</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-1">
            <button type="submit" class="btn btn-dsm btn-sm flex-grow-1">Filter</button>
            <a href="{{ route('layanan.index') }}" class="btn btn-dsm-outline btn-sm">Reset</a>
        </div>
    </form>
</div>

<div class="dsm-card overflow-hidden mb-3">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Layanan / Item</th>
                    <th>Kategori</th>
                    <th class="text-end">Tarif</th>
                    <th class="text-center">Stok</th>
                    <th>Status</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($layanan as $ly)
                <tr>
                    <td class="small fw-semibold">{{ $ly->kode_layanan }}</td>
                    <td>
                        <div class="fw-medium">{{ $ly->nama_layanan }}</div>
                        <div class="text-muted small">{{ $ly->deskripsi_layanan }}</div>
                    </td>
                    <td><span class="dsm-badge {{ $ly->jenis_item === 'sks' ? 'badge-sks' : 'status-menunggu' }}">{{ $ly->jenis_label }}</span></td>
                    <td class="text-end fw-semibold">Rp {{ number_format($ly->tarif_layanan, 0, ',', '.') }}</td>
                    <td class="text-center">
                        @if($ly->jenis_item === 'obat')
                            <span class="dsm-badge {{ $ly->stok <= 20 ? 'status-sebagian' : 'status-lunas' }}">{{ $ly->stok }} {{ $ly->satuan }}</span>
                        @else
                            <span class="text-muted small">-</span>
                        @endif
                    </td>
                    <td><span class="dsm-badge {{ $ly->is_active ? 'status-lunas' : 'status-menunggu' }}">{{ $ly->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td class="text-end text-nowrap">
                        @if($ly->jenis_item === 'obat')
                            <button class="btn btn-dsm-outline btn-sm" data-bs-toggle="modal" data-bs-target="#stokModal{{ $ly->id }}">Stok</button>
                            <div class="modal fade text-start" id="stokModal{{ $ly->id }}" tabindex="-1">
                                <div class="modal-dialog modal-dialog-centered modal-sm">
                                    <form action="{{ route('layanan.stok', $ly) }}" method="POST" class="modal-content border-0 rounded-4 shadow">
                                        @csrf
                                        <div class="modal-header"><h6 class="modal-title fw-bold">Stok: {{ $ly->nama_layanan }}</h6><button type="button" class="btn-close" data-bs-dismiss="modal"></button></div>
                                        <div class="modal-body">
                                            <div class="mb-2"><label class="small fw-semibold">Tipe</label><select name="tipe" class="form-select form-select-sm"><option value="masuk">Obat Masuk (+)</option><option value="keluar">Obat Keluar (-)</option></select></div>
                                            <div class="mb-2"><label class="small fw-semibold">Jumlah</label><input type="number" name="jumlah" min="1" value="10" class="form-control form-control-sm" required></div>
                                            <div class="mb-0"><label class="small fw-semibold">Keterangan</label><input type="text" name="keterangan" class="form-control form-control-sm" placeholder="Restock DSM"></div>
                                        </div>
                                        <div class="modal-footer"><button type="submit" class="btn btn-dsm btn-sm w-100">Simpan Stok</button></div>
                                    </form>
                                </div>
                            </div>
                        @endif
                        <a href="{{ route('layanan.edit', $ly) }}" class="btn btn-dsm-outline btn-sm">Edit</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada data layanan.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($layanan->hasPages())<div class="p-3 border-top">{{ $layanan->links() }}</div>@endif
</div>

<div class="dsm-card overflow-hidden">
    <div class="p-3 border-bottom fw-bold">Log Keluar-Masuk Obat Terbaru</div>
    <div class="table-responsive">
        <table class="table mb-0 small">
            <thead><tr><th>Waktu</th><th>Obat</th><th>Tipe</th><th class="text-center">Qty</th><th>Stok Akhir</th><th>Keterangan</th></tr></thead>
            <tbody>
                @forelse($obatLogs as $log)
                <tr>
                    <td>{{ $log->tanggal->format('d/m/Y H:i') }}</td>
                    <td class="fw-medium">{{ $log->layanan?->nama_layanan }}</td>
                    <td><span class="dsm-badge {{ $log->tipe === 'masuk' ? 'status-lunas' : 'badge-sks' }}">{{ ucfirst($log->tipe) }}</span></td>
                    <td class="text-center">{{ $log->jumlah }}</td>
                    <td>{{ $log->stok_sebelum }} &rarr; <strong>{{ $log->stok_sesudah }}</strong></td>
                    <td class="text-muted">{{ $log->keterangan }}</td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-3">Belum ada mutasi obat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
