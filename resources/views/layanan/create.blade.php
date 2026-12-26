@extends('layouts.app')
@section('title', 'Tambah Layanan')
@section('page-title', 'Tambah Tarif Layanan / Obat')
@section('content')
<div class="dsm-card p-4" style="max-width:720px;">
    <form action="{{ route('layanan.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-4"><label class="form-label small fw-semibold">Kode *</label><input type="text" name="kode_layanan" value="{{ old('kode_layanan') }}" class="form-control" placeholder="LYN-003" required></div>
            <div class="col-md-8"><label class="form-label small fw-semibold">Nama Layanan / Obat *</label><input type="text" name="nama_layanan" value="{{ old('nama_layanan') }}" class="form-control" required></div>
            <div class="col-md-4">
                <label class="form-label small fw-semibold">Kategori *</label>
                <select name="jenis_item" class="form-select" required>
                    <option value="konsultasi">Konsultasi</option>
                    <option value="tindakan">Tindakan Medis</option>
                    <option value="obat">Obat</option>
                    <option value="sks">SKS (Tetap bayar)</option>
                </select>
            </div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Tarif (Rp) *</label><input type="number" name="tarif_layanan" value="{{ old('tarif_layanan', 0) }}" min="0" class="form-control" required></div>
            <div class="col-md-2"><label class="form-label small fw-semibold">Satuan</label><input type="text" name="satuan" value="{{ old('satuan', 'Kali') }}" class="form-control"></div>
            <div class="col-md-2"><label class="form-label small fw-semibold">Stok Awal</label><input type="number" name="stok" value="{{ old('stok') }}" min="0" class="form-control" placeholder="Obat"></div>
            <div class="col-12"><label class="form-label small fw-semibold">Deskripsi</label><textarea name="deskripsi_layanan" rows="2" class="form-control">{{ old('deskripsi_layanan') }}</textarea></div>
            <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="act" checked><label class="form-check-label small" for="act">Aktif digunakan di kasir</label></div></div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-dsm px-4">Simpan</button>
            <a href="{{ route('layanan.index') }}" class="btn btn-dsm-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
