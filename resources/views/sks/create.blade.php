@extends('layouts.app')
@section('title', 'Terbitkan SKS')
@section('page-title', 'Terbitkan Surat Keterangan Sehat')
@section('page-subtitle', 'Data divalidasi oleh dokter/tenaga medis berwenang')

@section('content')
<div class="dsm-card p-4" style="max-width:780px;">
    <form action="{{ route('sks.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label small fw-semibold">Nomor Surat *</label><input type="text" name="nomor_surat" value="{{ old('nomor_surat', $nomorSurat) }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Tanggal Terbit *</label><input type="date" name="tanggal_terbit" value="{{ old('tanggal_terbit', now()->toDateString()) }}" class="form-control" required></div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Pasien *</label>
                <select name="pasien_id" class="form-select" required>
                    <option value="">-- Pilih pasien --</option>
                    @foreach($pasienList as $p)
                        <option value="{{ $p->id }}" {{ old('pasien_id', $selectedPasienId) == $p->id ? 'selected' : '' }}>{{ $p->nama_pasien }} ({{ $p->no_rm }})</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Tautkan Transaksi Kasir (opsional)</label>
                <select name="transaksi_id" class="form-select">
                    <option value="">-- Tidak ditautkan --</option>
                    @foreach($transaksiList as $t)
                        <option value="{{ $t->id }}" {{ old('transaksi_id', $selectedTransaksiId) == $t->id ? 'selected' : '' }}>{{ $t->kode_transaksi }} — {{ $t->pasien?->nama_pasien }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Keperluan *</label><input type="text" name="keperluan" value="{{ old('keperluan', 'Persyaratan Administrasi / Ujian') }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Hasil Pemeriksaan *</label><input type="text" name="hasil_pemeriksaan" value="{{ old('hasil_pemeriksaan', 'Sehat Jasmani dan Rohani') }}" class="form-control" required></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Berat Badan</label><input type="text" name="berat_badan" value="{{ old('berat_badan') }}" class="form-control" placeholder="55 kg"></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Tinggi Badan</label><input type="text" name="tinggi_badan" value="{{ old('tinggi_badan') }}" class="form-control" placeholder="165 cm"></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Tekanan Darah</label><input type="text" name="tekanan_darah" value="{{ old('tekanan_darah') }}" class="form-control" placeholder="120/80 mmHg"></div>
            <div class="col-md-3"><label class="form-label small fw-semibold">Gol. Darah</label><input type="text" name="golongan_darah" value="{{ old('golongan_darah') }}" class="form-control" placeholder="O"></div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Status Validasi *</label>
                <select name="status_validasi" class="form-select">
                    <option value="tervalidasi">Tervalidasi (Siap Cetak)</option>
                    <option value="menunggu">Menunggu Validasi</option>
                </select>
            </div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Keterangan Tambahan</label><input type="text" name="keterangan" value="{{ old('keterangan') }}" class="form-control"></div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-dsm px-4">Simpan SKS</button>
            <a href="{{ route('sks.index') }}" class="btn btn-dsm-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
