@extends('layouts.app')
@section('title', 'Tambah Pasien')
@section('page-title', 'Tambah Pasien Baru')
@section('page-subtitle', 'Registrasi identitas pasien Klinik DSM UNISA')

@section('content')
<div class="dsm-card p-4" style="max-width:760px;">
    <form action="{{ route('pasien.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-4">
                <label class="form-label small fw-semibold">No. Rekam Medis *</label>
                <input type="text" name="no_rm" value="{{ old('no_rm', $nextRm) }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">NIM / No. KTM</label>
                <input type="text" name="nim_ktm" value="{{ old('nim_ktm') }}" class="form-control" placeholder="Wajib jika warga UNISA">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Status Warga *</label>
                <select name="status_warga" class="form-select" required>
                    <option value="mahasiswa_unisa" {{ old('status_warga') === 'mahasiswa_unisa' ? 'selected' : '' }}>Mahasiswa UNISA (DSM)</option>
                    <option value="sivitas_unisa" {{ old('status_warga') === 'sivitas_unisa' ? 'selected' : '' }}>Sivitas UNISA (DSM)</option>
                    <option value="umum" {{ old('status_warga') === 'umum' ? 'selected' : '' }}>Umum / Non-UNISA</option>
                </select>
            </div>
            <div class="col-md-8">
                <label class="form-label small fw-semibold">Nama Lengkap Pasien *</label>
                <input type="text" name="nama_pasien" value="{{ old('nama_pasien') }}" class="form-control" required>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Jenis Kelamin *</label>
                <select name="jenis_kelamin" class="form-select" required>
                    <option value="Perempuan" {{ old('jenis_kelamin') === 'Perempuan' ? 'selected' : '' }}>Perempuan</option>
                    <option value="Laki-laki" {{ old('jenis_kelamin') === 'Laki-laki' ? 'selected' : '' }}>Laki-laki</option>
                </select>
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Tanggal Lahir</label>
                <input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">No. Telepon / WA</label>
                <input type="text" name="no_telepon" value="{{ old('no_telepon') }}" class="form-control">
            </div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Poli Tujuan *</label>
                <input type="text" name="poli_tujuan" value="{{ old('poli_tujuan', 'Poli Umum') }}" class="form-control" required>
            </div>
            <div class="col-12">
                <label class="form-label small fw-semibold">Alamat</label>
                <textarea name="alamat" rows="2" class="form-control">{{ old('alamat') }}</textarea>
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-dsm px-4">Simpan Pasien</button>
            <a href="{{ route('pasien.index') }}" class="btn btn-dsm-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
