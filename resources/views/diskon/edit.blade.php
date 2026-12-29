@extends('layouts.app')

@section('title', 'Edit Diskon')

@section('content')
<div style="padding:20px;max-width:640px;">
    <h2>Edit Aturan Diskon</h2>

    @if($errors->any())
        <div style="padding:10px 14px;background:#fee2e2;color:#991b1b;border-radius:6px;margin-bottom:14px;">
            <ul style="margin:0;padding-left:18px;">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('diskon.update', $diskon) }}" method="POST" style="background:#fff;padding:18px;border-radius:8px;">
        @csrf
        @method('PUT')

        <div style="margin-bottom:12px;">
            <label>Nama Diskon</label><br>
            <input type="text" name="nama_diskon" value="{{ old('nama_diskon', $diskon->nama_diskon) }}" required style="width:100%;padding:8px;">
        </div>

        <div style="margin-bottom:12px;">
            <label>Kategori Diskon</label><br>
            <select name="kategori_diskon" id="kategori_diskon" required style="width:100%;padding:8px;">
                <option value="persen" @selected(old('kategori_diskon', $diskon->kategori_diskon) === 'persen')>Persen (%)</option>
                <option value="nominal" @selected(old('kategori_diskon', $diskon->kategori_diskon) === 'nominal')>Nominal (Rp)</option>
            </select>
        </div>

        <div style="margin-bottom:12px;">
            <label>Nilai Diskon <span id="hint_diskon" style="font-size:12px;color:#64748b;">(maks. 100%)</span></label><br>
            <input type="number" step="0.01" min="0" max="100" name="nilai_diskon" id="nilai_diskon" value="{{ old('nilai_diskon', $diskon->nilai_diskon) }}" required style="width:100%;padding:8px;">
        </div>

        <div style="margin-bottom:12px;">
            <label>Target Warga</label><br>
            <select name="target_warga" style="width:100%;padding:8px;">
                <option value="">Semua / Umum</option>
                <option value="mahasiswa_unisa" @selected(old('target_warga', $diskon->target_warga) === 'mahasiswa_unisa')>Mahasiswa UNISA</option>
                <option value="sivitas_unisa" @selected(old('target_warga', $diskon->target_warga) === 'sivitas_unisa')>Sivitas UNISA</option>
                <option value="umum" @selected(old('target_warga', $diskon->target_warga) === 'umum')>Umum</option>
            </select>
        </div>

        <div style="margin-bottom:12px;">
            <label>Status</label><br>
            <select name="status_diskon" required style="width:100%;padding:8px;">
                <option value="aktif" @selected(old('status_diskon', $diskon->status_diskon) === 'aktif')>Aktif</option>
                <option value="nonaktif" @selected(old('status_diskon', $diskon->status_diskon) === 'nonaktif')>Nonaktif</option>
            </select>
        </div>

        <div style="margin-bottom:12px;">
            <label>
                <input type="checkbox" name="berlaku_untuk_sks" value="1" @checked(old('berlaku_untuk_sks', $diskon->berlaku_untuk_sks))>
                Berlaku untuk Surat Keterangan Sehat (SKS)
            </label>
        </div>

        <div style="margin-bottom:16px;">
            <label>Keterangan</label><br>
            <textarea name="keterangan" rows="3" style="width:100%;padding:8px;">{{ old('keterangan', $diskon->keterangan) }}</textarea>
        </div>

        <button type="submit" style="padding:8px 16px;background:#0f5132;color:#fff;border:none;border-radius:6px;cursor:pointer;">Update</button>
        <a href="{{ route('diskon.index') }}" style="margin-left:10px;">Batal</a>
    </form>
</div>

<script>
    (function () {
        const kategoriEl = document.getElementById('kategori_diskon');
        const nilaiEl = document.getElementById('nilai_diskon');
        const hintEl = document.getElementById('hint_diskon');

        function syncBatasDiskon() {
            if (kategoriEl.value === 'persen') {
                nilaiEl.max = '100';
                hintEl.textContent = '(maks. 100%)';
                if (nilaiEl.value !== '' && parseFloat(nilaiEl.value) > 100) {
                    nilaiEl.value = '100';
                }
            } else {
                nilaiEl.removeAttribute('max');
                hintEl.textContent = '(nominal rupiah)';
            }
        }

        kategoriEl.addEventListener('change', syncBatasDiskon);
        syncBatasDiskon();
    })();
</script>
@endsection