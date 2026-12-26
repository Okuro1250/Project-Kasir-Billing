@extends('layouts.app')
@section('title', 'Edit Diskon')
@section('page-title', 'Edit Aturan Diskon')
@section('content')
<div class="dsm-card p-4" style="max-width:680px;">
    <form action="{{ route('diskon.update', $diskon) }}" method="POST">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-12"><label class="form-label small fw-semibold">Nama Diskon *</label><input type="text" name="nama_diskon" value="{{ old('nama_diskon', $diskon->nama_diskon) }}" class="form-control" required></div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Kategori *</label>
                <select name="kategori_diskon" class="form-select">
                    <option value="persen" {{ $diskon->kategori_diskon === 'persen' ? 'selected' : '' }}>Persen (%)</option>
                    <option value="nominal" {{ $diskon->kategori_diskon === 'nominal' ? 'selected' : '' }}>Nominal (Rp)</option>
                </select>
            </div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Nilai *</label><input type="number" step="0.01" min="0" name="nilai_diskon" value="{{ old('nilai_diskon', (float) $diskon->nilai_diskon) }}" class="form-control" required></div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Target Warga</label>
                <select name="target_warga" class="form-select">
                    <option value="">Semua</option>
                    <option value="mahasiswa_unisa" {{ $diskon->target_warga === 'mahasiswa_unisa' ? 'selected' : '' }}>Mahasiswa UNISA</option>
                    <option value="sivitas_unisa" {{ $diskon->target_warga === 'sivitas_unisa' ? 'selected' : '' }}>Sivitas UNISA</option>
                    <option value="umum" {{ $diskon->target_warga === 'umum' ? 'selected' : '' }}>Umum</option>
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Status</label>
                <select name="status_diskon" class="form-select">
                    <option value="aktif" {{ $diskon->status_diskon === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ $diskon->status_diskon === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>
            <div class="col-md-6 d-flex align-items-end">
                <div class="form-check mb-2"><input class="form-check-input" type="checkbox" name="berlaku_untuk_sks" value="1" id="bSks" {{ $diskon->berlaku_untuk_sks ? 'checked' : '' }}><label class="form-check-label small" for="bSks">Berlaku juga untuk item SKS</label></div>
            </div>
            <div class="col-12"><label class="form-label small fw-semibold">Keterangan</label><textarea name="keterangan" rows="2" class="form-control">{{ old('keterangan', $diskon->keterangan) }}</textarea></div>
        </div>
        <div class="d-flex justify-content-between mt-4">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dsm px-4">Perbarui</button>
                <a href="{{ route('diskon.index') }}" class="btn btn-dsm-outline">Batal</a>
            </div>
            <button type="button" class="btn btn-outline-danger btn-sm" onclick="if(confirm('Hapus diskon ini?')) document.getElementById('delDk').submit()">Hapus</button>
        </div>
    </form>
    <form id="delDk" action="{{ route('diskon.destroy', $diskon) }}" method="POST" class="d-none">@csrf @method('DELETE')</form>
</div>
@endsection
