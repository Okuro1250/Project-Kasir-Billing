@extends('layouts.app')
@section('title', 'Terbitkan SKS')
@section('page-title', 'Terbitkan Surat Keterangan Sehat')

@section('content')
    <section class="content-card">
        <form method="POST" action="{{ route('sks.store') }}">
            @csrf
            <div class="form-grid">
                <label class="field">Nomor surat<input name="nomor_surat" value="{{ old('nomor_surat', $nomorSurat) }}" maxlength="60" required></label>
                <label class="field">Pasien
                    <select name="pasien_id" required>
                        <option value="">Pilih pasien</option>
                        @foreach ($pasienList as $pasien)
                            <option value="{{ $pasien->id }}" @selected(old('pasien_id', $selectedPasienId) == $pasien->id)>{{ $pasien->no_rm }} — {{ $pasien->nama_pasien }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="field">Kunjungan
                    <select name="rekam_medis_id">
                        <option value="">Tidak dipilih</option>
                        @foreach ($rekamMedisList as $kunjungan)
                            <option value="{{ $kunjungan->id }}">{{ $kunjungan->no_kunjungan }} — {{ $kunjungan->pasien->nama_pasien }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="field">Transaksi terkait
                    <select name="transaksi_id">
                        <option value="">Tidak dipilih</option>
                        @foreach ($transaksiList as $transaksi)
                            <option value="{{ $transaksi->id }}" @selected(old('transaksi_id', $selectedTransaksiId) == $transaksi->id)>{{ $transaksi->kode_transaksi }} — {{ $transaksi->pasien?->nama_pasien }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="field">Tanggal terbit<input type="date" name="tanggal_terbit" value="{{ old('tanggal_terbit', today()->toDateString()) }}" required></label>
                <label class="field">Keperluan<input name="keperluan" value="{{ old('keperluan', 'Administrasi Kampus / Ujian') }}" maxlength="160" required></label>
                <label class="field">Hasil pemeriksaan<input name="hasil_pemeriksaan" maxlength="160" required></label>
                <label class="field">Berat badan<input name="berat_badan" maxlength="20"></label>
                <label class="field">Tinggi badan<input name="tinggi_badan" maxlength="20"></label>
                <label class="field">Tekanan darah<input name="tekanan_darah" maxlength="30"></label>
                <label class="field">Golongan darah<input name="golongan_darah" maxlength="5"></label>
                <label class="field">Status validasi
                    <select name="status_validasi" required>
                        <option value="menunggu" @selected(old('status_validasi', 'menunggu') === 'menunggu')>Menunggu</option>
                        <option value="tervalidasi" @selected(old('status_validasi') === 'tervalidasi')>Tervalidasi</option>
                    </select>
                </label>
            </div>
            <label class="field">Keterangan<textarea name="keterangan" maxlength="500">{{ old('keterangan') }}</textarea></label>
            <button class="button" type="submit">Simpan SKS</button>
        </form>
    </section>
@endsection
