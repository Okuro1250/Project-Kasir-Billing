@extends('layouts.app')
@section('title', 'Edit Pasien')
@section('page-title', 'Edit Data Pasien')
@section('page-subtitle', $pasien->no_rm . ' — ' . $pasien->nama_pasien)

@section('content')
<div class="dsm-card p-4" style="max-width:760px;">
    <form action="{{ route('pasien.update', $pasien) }}" method="POST">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">No. Rekam Medis *</label>
                <input type="text" name="no_rm" value="{{ old('no_rm', $pasien->no_rm) }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">NIM / No. KTM</label>
                <input type="text" name="nim_ktm" value="{{ old('nim_ktm', $pasien->nim_ktm) }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Status Warga *</label>
                <select name="status_warga" class="form-select" required>
                    <option value="mahasiswa_unisa" {{ old('status_warga', $pasien->status_warga) === 'mahasiswa_unisa' ? 'selected' : '' }}>Mahasiswa UNISA (DSM)</option>
                    <option value="sivitas_unisa" {{ old('status_warga', $pasien->status_warga) === 'sivitas_unisa' ? 'selected' : '' }}>Sivitas UNISA (DSM)</option>
                    <option value="umum" {{ old('status_warga', $pasien->status_warga) === 'umum' ? 'selected' : '' }}>Umum / Non-UNISA</option>
                </select>
            </div>
            <div class="col-md-8">
                <label class="form-label small fw-semibold">Nama Lengkap Pasien *</label>
                <input type="text" name="nama_pasien" value="{{ old('nama_pasien', $pasien->nama_pasien) }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Jenis Kelamin *</label>
                <select name="jenis_kelamin" class="form-select" required>
                    <option value="Perempuan" {{ old('jenis_kelamin', $pasien->jenis_kelamin) === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    <option value="Laki-laki" {{ old('jenis_kelamin', $pasien->jenis_kelamin) === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $pasien->tanggal_lahir?->format('Y-m-d')) }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">No. Telepon / WA</label>
                <input type="text" name="no_telepon" value="{{ old('no_telepon', $pasien->no_telepon) }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Poli Tujuan *</label>
                <input type="text" name="poli_tujuan" value="{{ old('poli_tujuan', $pasien->poli_tujuan) }}" class="form-control" required>
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Alamat</label>
                <textarea name="alamat" rows="2" class="form-control">{{ old('alamat', $pasien->alamat) }}</textarea>
            </div>
        </div>
        <div class="d-flex justify-content-between align-items-center mt-4">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dsm px-4">Perbarui</button>
                <a href="{{ route('pasien.show', $pasien) }}" class="btn btn-dsm-outline">Batal</a>
            </div>
            <button type="button" class="btn btn-outline-danger btn-sm" onclick="if(confirm('Hapus data pasien beserta riwayatnya?')) document.getElementById('delPasien').submit()">Hapus</button>
        </div>
    </form>
    <form id="delPasien" action="{{ route('pasien.destroy', $pasien) }}" method="POST" class="d-none">@csrf @method('DELETE')</form>
</div>
@endsection
