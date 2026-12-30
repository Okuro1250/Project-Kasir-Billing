@extends('layouts.app')

@section('title', 'Terbitkan Dokumen Klinis')
@section('page-title', 'Terbitkan Dokumen Klinis')

@section('content')
    <section class="content-card">
        <form method="POST" action="{{ route('dokumen-klinis.store') }}">
            @csrf
            <div class="form-grid">
                <label class="field">Jenis dokumen
                    <select name="jenis_dokumen" required>
                        @foreach ($jenisDokumen as $value => $label)
                            <option value="{{ $value }}" @selected(old('jenis_dokumen') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="field">Pasien
                    <select name="pasien_id" required>
                        <option value="">Pilih pasien</option>
                        @foreach ($pasienList as $pasien)
                            <option value="{{ $pasien->id }}" @selected(old('pasien_id') == $pasien->id)>{{ $pasien->no_rm }} — {{ $pasien->nama_pasien }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="field">Kunjungan terkait (opsional)
                    <select name="rekam_medis_id">
                        <option value="">Tanpa kunjungan</option>
                        @foreach ($rekamMedisList as $kunjungan)
                            <option value="{{ $kunjungan->id }}" @selected(old('rekam_medis_id') == $kunjungan->id)>{{ $kunjungan->no_kunjungan }} — {{ $kunjungan->pasien->nama_pasien }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="field">Tanggal terbit<input type="date" name="tanggal_terbit" value="{{ old('tanggal_terbit', today()->toDateString()) }}" required></label>
                <label class="field">Keperluan<input name="keperluan" maxlength="200" value="{{ old('keperluan') }}"></label>
                <label class="field">Diagnosis<input name="diagnosis" maxlength="200" value="{{ old('diagnosis') }}"></label>
                <label class="field">Tujuan rujukan<input name="tujuan_rujukan" maxlength="200" value="{{ old('tujuan_rujukan') }}"></label>
            </div>
            <label class="field">Isi / ringkasan<textarea name="isi_dokumen" maxlength="10000">{{ old('isi_dokumen') }}</textarea></label>
            <label class="field">Rekomendasi<textarea name="rekomendasi" maxlength="5000">{{ old('rekomendasi') }}</textarea></label>
            <button class="button" type="submit">Simpan dan terbitkan</button>
            <a class="button button-secondary" href="{{ route('dokumen-klinis.index') }}">Batal</a>
        </form>
    </section>
@endsection
