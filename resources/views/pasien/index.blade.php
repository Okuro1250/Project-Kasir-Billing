@extends('layouts.app')
@section('title', 'Data Pasien')
@section('page-title', 'Data Pasien')
@section('page-subtitle', 'Pengelolaan identitas pasien warga UNISA dan umum')

@section('topbar-actions')
    <a href="{{ route('pasien.create') }}" class="btn btn-dsm btn-sm px-3"><i class="bi bi-person-plus me-1"></i> Pasien Baru</a>
@endsection

@section('content')
<div class="dsm-card p-3 mb-3">
    <form method="GET" action="{{ route('pasien.index') }}" class="row g-2 align-items-end">
        <div class="col-md-5">
            <label class="form-label small text-muted mb-1">Cari Pasien</label>
            <input type="text" name="q" value="{{ $q }}" class="form-control form-control-sm" placeholder="Nama, No. RM, NIM/KTM, atau nomor HP...">
        </div>
        <div class="col-md-4">
            <label class="form-label small text-muted mb-1">Status Warga</label>
            <select name="status" class="form-select form-select-sm">
                <option value="">Semua status</option>
                <option value="mahasiswa_unisa" {{ $status === 'mahasiswa_unisa' ? 'selected' : '' }}>Mahasiswa UNISA (DSM)</option>
                <option value="sivitas_unisa" {{ $status === 'sivitas_unisa' ? 'selected' : '' }}>Sivitas UNISA (DSM)</option>
                <option value="umum" {{ $status === 'umum' ? 'selected' : '' }}>Umum / Non-UNISA</option>
            </select>
        </div>
        <div class="col-md-3 d-flex gap-1">
            <button type="submit" class="btn btn-dsm btn-sm flex-grow-1">Cari</button>
            <a href="{{ route('pasien.index') }}" class="btn btn-dsm-outline btn-sm">Reset</a>
        </div>
    </form>
</div>

<div class="dsm-card overflow-hidden">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead>
                <tr>
                    <th>No. RM</th>
                    <th>Nama Pasien</th>
                    <th>NIM / KTM</th>
                    <th>Poli</th>
                    <th>Status Warga</th>
                    <th class="text-end">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pasien as $p)
                <tr>
                    <td class="fw-semibold small">{{ $p->no_rm }}</td>
                    <td>
                        <div class="fw-medium">{{ $p->nama_pasien }}</div>
                        <div class="text-muted small">{{ $p->jenis_kelamin }} &bull; {{ $p->no_telepon ?: '-' }}</div>
                    </td>
                    <td class="small">{{ $p->nim_ktm ?: '-' }}</td>
                    <td class="small">{{ $p->poli_tujuan }}</td>
                    <td>
                        <span class="dsm-badge {{ $p->isWargaUnisa() ? 'badge-dsm' : 'status-menunggu' }}">
                            {{ $p->status_warga_label }}
                        </span>
                    </td>
                    <td class="text-end text-nowrap">
                        <a href="{{ route('pasien.show', $p) }}" class="btn btn-dsm-outline btn-sm">Detail</a>
                        <a href="{{ route('pasien.edit', $p) }}" class="btn btn-dsm-outline btn-sm">Edit</a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="6" class="text-center text-muted py-4">Belum ada data pasien.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    @if($pasien->hasPages())
        <div class="p-3 border-top">{{ $pasien->links() }}</div>
    @endif
</div>
@endsection
