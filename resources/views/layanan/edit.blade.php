@extends('layouts.app')
@section('title', 'Edit Layanan')
@section('page-title', 'Edit Layanan / Obat')

@section('content')
    <section class="content-card">
        <form method="POST" action="{{ route('layanan.update', $layanan) }}">
            @csrf @method('PUT')
            <div class="form-grid">
                <label class="field">Kode<input name="kode_layanan" value="{{ old('kode_layanan', $layanan->kode_layanan) }}" maxlength="30" required></label>
                <label class="field">Nama<input name="nama_layanan" value="{{ old('nama_layanan', $layanan->nama_layanan) }}" maxlength="120" required></label>
                <label class="field">Jenis
                    <select name="jenis_item" required>
                        @foreach (['konsultasi', 'tindakan', 'obat', 'sks'] as $jenis)
                            <option value="{{ $jenis }}" @selected(old('jenis_item', $layanan->jenis_item) === $jenis)>{{ ucfirst($jenis) }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="field">Tarif<input type="number" min="0" step="0.01" name="tarif_layanan" value="{{ old('tarif_layanan', $layanan->tarif_layanan) }}" required></label>
                <label class="field">Satuan<input name="satuan" maxlength="30" value="{{ old('satuan', $layanan->satuan) }}"></label>
                <label class="field">Stok<input type="number" min="0" name="stok" value="{{ old('stok', $layanan->stok) }}"></label>
            </div>
            <label class="field">Deskripsi<textarea name="deskripsi_layanan" maxlength="500">{{ old('deskripsi_layanan', $layanan->deskripsi_layanan) }}</textarea></label>
            <label><input type="checkbox" name="is_active" value="1" @checked(old('is_active', $layanan->is_active))> Aktif</label>
            <p><button class="button" type="submit">Simpan perubahan</button></p>
        </form>
    </section>
@endsection
