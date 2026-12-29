@extends('layouts.app')

@section('title', 'Edit Layanan')

@section('content')
<div style="padding:20px;max-width:640px;">
    <h2>Edit Tarif Layanan</h2>

    @if($errors->any())
        <div style="padding:10px 14px;background:#fee2e2;color:#991b1b;border-radius:6px;margin-bottom:14px;">
            <ul style="margin:0;padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('layanan.update', $layanan) }}" method="POST" style="background:#fff;padding:18px;border-radius:8px;">
        @csrf
        @method('PUT')

        <div style="margin-bottom:12px;">
            <label>Kode Layanan</label><br>
            <input type="text" name="kode_layanan" value="{{ old('kode_layanan', $layanan->kode_layanan) }}" required style="width:100%;padding:8px;">
        </div>

        <div style="margin-bottom:12px;">
            <label>Nama Layanan</label><br>
            <input type="text" name="nama_layanan" value="{{ old('nama_layanan', $layanan->nama_layanan) }}" required style="width:100%;padding:8px;">
        </div>

        <div style="margin-bottom:12px;">
            <label>Jenis Item</label><br>
            <select name="jenis_item" id="jenis_item" required style="width:100%;padding:8px;">
                <option value="konsultasi" @selected(old('jenis_item', $layanan->jenis_item) === 'konsultasi')>Konsultasi</option>
                <option value="tindakan" @selected(old('jenis_item', $layanan->jenis_item) === 'tindakan')>Tindakan</option>
                <option value="obat" @selected(old('jenis_item', $layanan->jenis_item) === 'obat')>Obat</option>
                <option value="sks" @selected(old('jenis_item', $layanan->jenis_item) === 'sks')>SKS</option>
            </select>
        </div>

        <div style="margin-bottom:12px;">
            <label>Tarif Layanan (Rp)</label><br>
            <input type="number" step="0.01" min="0" name="tarif_layanan" value="{{ old('tarif_layanan', $layanan->tarif_layanan) }}" required style="width:100%;padding:8px;">
        </div>

        <div style="margin-bottom:12px;">
            <label>Satuan</label><br>
            <input type="text" name="satuan" value="{{ old('satuan', $layanan->satuan) }}" style="width:100%;padding:8px;">
        </div>

        <div id="wrap_stok" style="margin-bottom:12px;display:none;">
            <label>Stok Obat</label><br>
            <input type="number" min="0" name="stok" id="stok_input" value="{{ old('stok', $layanan->stok ?? 0) }}" style="width:100%;padding:8px;">
        </div>

        <div style="margin-bottom:12px;">
            <label>
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $layanan->is_active))>
                Aktif
            </label>
        </div>

        <div style="margin-bottom:16px;">
            <label>Deskripsi</label><br>
            <textarea name="deskripsi_layanan" rows="3" style="width:100%;padding:8px;">{{ old('deskripsi_layanan', $layanan->deskripsi_layanan) }}</textarea>
        </div>

        <button type="submit" style="padding:8px 16px;background:#0f5132;color:#fff;border:none;border-radius:6px;cursor:pointer;">Update</button>
        <a href="{{ route('layanan.index') }}" style="margin-left:10px;">Batal</a>
    </form>
</div>

<script>
    (function () {
        const jenisEl = document.getElementById('jenis_item');
        const wrapStok = document.getElementById('wrap_stok');
        const stokInput = document.getElementById('stok_input');

        function toggleStok() {
            const isObat = jenisEl.value === 'obat';
            wrapStok.style.display = isObat ? 'block' : 'none';
            stokInput.disabled = !isObat;
        }

        jenisEl.addEventListener('change', toggleStok);
        toggleStok();
    })();
</script>
@endsection