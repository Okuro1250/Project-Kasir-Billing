@extends('layouts.app')
@section('title', 'Tambah Diskon')
@section('page-title', 'Tambah Aturan Diskon')
@section('content')
<div class="dsm-card p-4" style="max-width:680px;">
    <form action="{{ route('diskon.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-12"><label class="form-label small fw-semibold">Nama Diskon *</label><input type="text" name="nama_diskon" value="{{ old('nama_diskon') }}" class="form-control" required></div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Kategori *</label>
                <select name="kategori_diskon" class="form-select"><option value="persen">Persen (%)</option><option value="nominal">Nominal (Rp)</option></select>
            </div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Nilai *</label><input type="number" step="0.01" min="0" name="nilai_diskon" value="{{ old('nilai_diskon', 100) }}" class="form-control" required></div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Target Warga</label>
                <select name="target_warga" class="form-select">
                    <option value="">Semua</option>
                    <option value="mahasiswa_unisa">Mahasiswa UNISA</option>
                    <option value="sivitas_unisa">Sivitas UNISA</option>
                    <option value="umum">Umum</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Status</label>
                <select name="status_diskon" class="form-select"><option value="aktif">Aktif</option><option value="nonaktif">Nonaktif</option></select>
            </div>
            <div class="col-md-6 d-flex align-items-end">
                <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="berlaku_untuk_sks" value="1" id="bSks"><label class="form-check-label small" for="bSks">Berlaku juga untuk item SKS</label></div>
            </div>
            <div class="col-12"><label class="form-label small fw-semibold">Keterangan</label><textarea name="keterangan" rows="2" class="form-control">{{ old('keterangan') }}</textarea></div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-dsm px-4">Simpan</button>
            <a href="{{ route('diskon.index') }}" class="btn btn-dsm-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
