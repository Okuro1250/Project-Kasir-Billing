@extends('layouts.app')
@section('title', 'Input RME')
@section('page-title', 'Input Pemeriksaan / RME Ringkas')
@section('page-subtitle', 'Otomatis membuat antrean tagihan kasir dan (opsional) validasi SKS')

@section('content')
<div class="dsm-card p-4" style="max-width:860px;">
    <form action="{{ route('rekam-medis.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-7">
                <label class="form-label small fw-semibold">Pasien *</label>
                <select name="pasien_id" class="form-select" required>
                    <option value="">-- Pilih pasien --</option>
                    @foreach($pasienList as $p)
                        <option value="{{ $p->id }}" {{ old('pasien_id', $selectedPasienId) == $p->id ? 'selected' : '' }}>
                            {{ $p->nama_pasien }} ({{ $p->no_rm }}) — {{ $p->status_warga_label }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-5">
                <label class="form-label small fw-semibold">Poli Tujuan *</label>
                <input type="text" name="poli_tujuan" value="{{ old('poli_tujuan', 'Poli Umum') }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Keluhan Utama</label>
                <textarea name="keluhan" rows="2" class="form-control">{{ old('keluhan') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Catatan Pelayanan / Resep</label>
                <textarea name="catatan_pelayanan" rows="2" class="form-control">{{ old('catatan_pelayanan') }}</textarea>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Hasil Pemeriksaan *</label>
                <input type="text" name="hasil_pemeriksaan" value="{{ old('hasil_pemeriksaan', 'Sehat Jasmani dan Rohani') }}" class="form-control" required>
            </div>
            <div class="col-md-2"><label class="form-label small fw-semibold">BB</label><input type="text" name="berat_badan" value="{{ old('berat_badan') }}" class="form-control" placeholder="55 kg"></div>
            <div class="col-md-2"><label class="form-label small fw-semibold">TB</label><input type="text" name="tinggi_badan" value="{{ old('tinggi_badan') }}" class="form-control" placeholder="165 cm"></div>
            <div class="col-md-2"><label class="form-label small fw-semibold">Gol. Darah</label><input type="text" name="golongan_darah" value="{{ old('golongan_darah') }}" class="form-control" placeholder="O"></div>
            <div class="col-md-4"><label class="form-label small fw-semibold">Tekanan Darah</label><input type="text" name="tekanan_darah" value="{{ old('tekanan_darah') }}" class="form-control" placeholder="120/80 mmHg"></div>

            <div class="col-12 pt-2 border-top">
                <label class="form-label small fw-semibold d-block">Pilih Layanan / Tindakan / Obat / SKS untuk Tagihan Kasir</label>
                <div class="row g-2">
                    @foreach($layananList as $ly)
                    <div class="col-md-6">
                        <label class="border rounded-3 p-2 d-flex align-items-center gap-2 w-100" style="cursor:pointer;">
                            <input type="checkbox" class="form-check-input m-0" name="layanan_ids[]" value="{{ $ly->id }}">
                            <span class="flex-grow-1 small">
                                <strong>{{ $ly->nama_layanan }}</strong>
                                <span class="text-muted d-block">{{ $ly->jenis_label }} &bull; Rp {{ number_format($ly->tarif_layanan, 0, ',', '.') }}</span>
                            </span>
                        </label>
                    </div>
                    @endforeach
                </div>
            </div>

            <div class="col-md-6">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="status_verifikasi_diskon" value="1" id="chkDisc" checked>
                    <label class="form-check-label small fw-medium" for="chkDisc">Verifikasi hak diskon DSM (jika warga UNISA)</label>
                </div>
                <div class="form-check mt-1">
                    <input class="form-check-input" type="checkbox" name="buat_tagihan" value="1" id="chkTrx" checked>
                    <label class="form-check-label small fw-medium" for="chkTrx">Otomatis kirim ke antrean Kasir &amp; Billing</label>
                </div>
            </div>
            <div class="col-md-6">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="buat_sks" value="1" id="chkSks">
                    <label class="form-check-label small fw-medium" for="chkSks">Sekaligus terbitkan Surat Keterangan Sehat (SKS)</label>
                </div>
                <input type="text" name="keperluan_sks" class="form-control form-control-sm mt-1" placeholder="Keperluan SKS (opsional, mis: Syarat Ujian)">
            </div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-dsm px-4">Simpan &amp; Teruskan ke Kasir</button>
            <a href="{{ route('rekam-medis.index') }}" class="btn btn-dsm-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
