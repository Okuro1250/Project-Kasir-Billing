@extends('layouts.app')
@section('title', 'Edit Layanan')
@section('page-title', 'Edit ' . $layanan->nama_layanan)
@section('content')
<div class="dsm-card p-4" style="max-width:720px;">
    <form action="{{ route('layanan.update', $layanan) }}" method="POST">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label small fw-semibold">Kode *</label><input type="text" name="kode_layanan" value="{{ old('kode_layanan', $layanan->kode_layanan) }}" class="form-control" required></div>
            <div class="col-md-8"><label class="form-label small fw-semibold">Nama Layanan / Obat *</label><input type="text" name="nama_layanan" value="{{ old('nama_layanan', $layanan->nama_layanan) }}" class="form-control" required></div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Kategori *</label>
                <select name="jenis_item" class="form-select" required>
                    @foreach(['konsultasi' => 'Konsultasi', 'tindakan' => 'Tindakan Medis', 'obat' => 'Obat', 'sks' => 'SKS (Tetap bayar)'] as $val => $lbl)
                        <option value="{{ $val }}" {{ old('jenis_item', $layanan->jenis_item) === $val ? 'selected' : '' }}>{{ $lbl }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Tarif (Rp) *</label><input type="number" name="tarif_layanan" value="{{ old('tarif_layanan', (int) $layanan->tarif_layanan) }}" min="0" class="form-control" required></div>
            <div class="col-md-2"><label class="form-label small fw-semibold">Satuan</label><input type="text" name="satuan" value="{{ old('satuan', $layanan->satuan) }}" class="form-control"></div>
            <div class="col-md-2"><label class="form-label small fw-semibold">Stok</label><input type="number" name="stok" value="{{ old('stok', $layanan->stok) }}" min="0" class="form-control"></div>
            <div class="col-12"><label class="form-label small fw-semibold">Deskripsi</label><textarea name="deskripsi_layanan" rows="2" class="form-control">{{ old('deskripsi_layanan', $layanan->deskripsi_layanan) }}</textarea></div>
            <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="act" {{ $layanan->is_active ? 'checked' : '' }}><label class="form-check-label small" for="act">Aktif digunakan di kasir</label></div></div>
        </div>
        <div class="d-flex justify-content-between mt-4">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dsm px-4">Perbarui</button>
                <a href="{{ route('layanan.index') }}" class="btn btn-dsm-outline">Batal</a>
            </div>
            <button type="button" class="btn btn-outline-danger btn-sm" onclick="if(confirm('Hapus item ini?')) document.getElementById('delLy').submit()">Hapus</button>
        </div>
    </form>
    <form id="delLy" action="{{ route('layanan.destroy', $layanan) }}" method="POST" class="d-none">@csrf @method('DELETE')</form>
</div>
@endsection
