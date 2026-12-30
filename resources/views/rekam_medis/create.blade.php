@extends('layouts.app')
@section('title', 'Kunjungan Baru')
@section('page-title', 'Catat Kunjungan RME')

@section('content')
    <section class="content-card">
        <form method="POST" action="{{ route('rekam-medis.store') }}">
            @csrf
            <div class="form-grid">
                <label class="field">Pasien
                    <select name="pasien_id" required>
                        <option value="">Pilih pasien</option>
                        @foreach ($pasienList as $pasien)
                            <option value="{{ $pasien->id }}" @selected(old('pasien_id', $selectedPasienId) == $pasien->id)>{{ $pasien->no_rm }} — {{ $pasien->nama_pasien }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="field">Poli tujuan<input name="poli_tujuan" value="{{ old('poli_tujuan') }}" maxlength="60" required></label>
                <label class="field">Keluhan<input name="keluhan" value="{{ old('keluhan') }}" maxlength="1000"></label>
                <label class="field">Hasil pemeriksaan<input name="hasil_pemeriksaan" value="{{ old('hasil_pemeriksaan') }}" maxlength="120" required></label>
                <label class="field">Berat badan<input name="berat_badan" value="{{ old('berat_badan') }}" maxlength="20"></label>
                <label class="field">Tinggi badan<input name="tinggi_badan" value="{{ old('tinggi_badan') }}" maxlength="20"></label>
                <label class="field">Tekanan darah<input name="tekanan_darah" value="{{ old('tekanan_darah') }}" maxlength="30"></label>
                <label class="field">Golongan darah<input name="golongan_darah" value="{{ old('golongan_darah') }}" maxlength="5"></label>
            </div>
            <label class="field">Catatan pelayanan<textarea name="catatan_pelayanan" maxlength="1000">{{ old('catatan_pelayanan') }}</textarea></label>
            <fieldset>
                <legend>Layanan / obat untuk tagihan</legend>
                @foreach ($layananList as $layanan)
                    <label>
                        <input type="checkbox" name="layanan_ids[]" value="{{ $layanan->id }}" @checked(in_array($layanan->id, old('layanan_ids', [])))>
                        {{ $layanan->nama_layanan }} — Rp {{ number_format((float) $layanan->tarif_layanan, 0, ',', '.') }}
                        @if ($layanan->jenis_item === 'obat') (stok {{ $layanan->stok ?? 'tidak terbatas' }}) @endif
                    </label><br>
                @endforeach
            </fieldset>
            <p><label><input type="checkbox" name="buat_tagihan" value="1" @checked(old('buat_tagihan', true))> Buat tagihan kasir</label></p>
            <p><label><input type="checkbox" name="buat_sks" value="1" @checked(old('buat_sks'))> Terbitkan SKS</label></p>
            <label class="field">Keperluan SKS<input name="keperluan_sks" value="{{ old('keperluan_sks') }}" maxlength="160"></label>
            <button class="button" type="submit">Simpan kunjungan</button>
        </form>
    </section>
@endsection
