@extends('layouts.app')

@section('title', 'Catat Kunjungan - Kasir Billing')

@section('page-title', 'Catat Kunjungan')

@section('content')
    <div class="page-stack">
        <div class="page-heading">
            <div>
                <h2>Rekam Medis Elektronik</h2>
                <p>Data kunjungan akan diteruskan ke antrean kasir beserta item tagihannya.</p>
            </div>
            <a class="button button-secondary" href="{{ route('rekam-medis.index') }}">Kembali ke antrean</a>
        </div>

        <section class="panel">
            <form method="POST" action="{{ route('rekam-medis.store') }}" class="form-stack">
                @csrf
                <div class="field-grid">
                    <div class="field">
                        <label for="pasien_id">Pasien</label>
                        <select name="pasien_id" id="pasien_id" required>
                            <option value="">Pilih pasien</option>
                            @foreach ($pasienList as $pasien)
                                <option value="{{ $pasien->id }}" @selected(old('pasien_id', $selectedPasienId) == $pasien->id)>
                                    {{ $pasien->nama_pasien }} — {{ $pasien->no_rm }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="field">
                        <label for="poli_tujuan">Poli tujuan</label>
                        <input id="poli_tujuan" name="poli_tujuan" value="{{ old('poli_tujuan') }}" maxlength="60" required>
                    </div>
                    <div class="field">
                        <label for="keluhan">Keluhan</label>
                        <textarea id="keluhan" name="keluhan" maxlength="1000">{{ old('keluhan') }}</textarea>
                    </div>
                    <div class="field">
                        <label for="catatan_pelayanan">Catatan pelayanan</label>
                        <textarea id="catatan_pelayanan" name="catatan_pelayanan" maxlength="1000">{{ old('catatan_pelayanan') }}</textarea>
                    </div>
                    <div class="field">
                        <label for="hasil_pemeriksaan">Hasil pemeriksaan</label>
                        <input id="hasil_pemeriksaan" name="hasil_pemeriksaan" value="{{ old('hasil_pemeriksaan') }}" maxlength="120" required>
                    </div>
                    <div class="field">
                        <label for="tekanan_darah">Tekanan darah</label>
                        <input id="tekanan_darah" name="tekanan_darah" value="{{ old('tekanan_darah') }}" maxlength="30" placeholder="Contoh: 120/80 mmHg">
                    </div>
                    <div class="field">
                        <label for="berat_badan">Berat badan</label>
                        <input id="berat_badan" name="berat_badan" value="{{ old('berat_badan') }}" maxlength="20" placeholder="kg">
                    </div>
                    <div class="field">
                        <label for="tinggi_badan">Tinggi badan</label>
                        <input id="tinggi_badan" name="tinggi_badan" value="{{ old('tinggi_badan') }}" maxlength="20" placeholder="cm">
                    </div>
                    <div class="field">
                        <label for="golongan_darah">Golongan darah</label>
                        <select id="golongan_darah" name="golongan_darah">
                            <option value="">Tidak diketahui</option>
                            @foreach (['A', 'B', 'AB', 'O'] as $golongan)
                                <option value="{{ $golongan }}" @selected(old('golongan_darah') === $golongan)>{{ $golongan }}</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="field">
                    <label for="layanan_ids">Item tagihan awal</label>
                    <select id="layanan_ids" name="layanan_ids[]" multiple>
                        @foreach ($layananList as $layanan)
                            <option value="{{ $layanan->id }}" @selected(in_array($layanan->id, (array) old('layanan_ids', [])))>
                                {{ $layanan->nama_layanan }} · {{ $layanan->jenis_label }} · Rp {{ number_format((float) $layanan->tarif_layanan, 0, ',', '.') }}
                            </option>
                        @endforeach
                    </select>
                    <span class="field-hint">Gunakan Ctrl atau Command untuk memilih lebih dari satu item.</span>
                </div>

                <label class="checkbox-row">
                    <input type="checkbox" name="buat_tagihan" value="1" @checked(old('buat_tagihan', true))>
                    <span><strong>Buat tagihan secara otomatis</strong><br><span class="muted">Tagihan dan rincian item akan masuk ke antrean kasir.</span></span>
                </label>
                <label class="checkbox-row">
                    <input type="checkbox" name="status_verifikasi_diskon" value="1" @checked(old('status_verifikasi_diskon'))>
                    <span><strong>Verifikasi diskon warga UNISA</strong><br><span class="muted">Diskon akan dihitung oleh sistem jika tersedia dan memenuhi ketentuan.</span></span>
                </label>
                <label class="checkbox-row">
                    <input type="checkbox" name="buat_sks" value="1" @checked(old('buat_sks'))>
                    <span><strong>Terbitkan Surat Keterangan Sehat</strong></span>
                </label>
                <div class="field">
                    <label for="keperluan_sks">Keperluan SKS <span class="muted">(jika diterbitkan)</span></label>
                    <input id="keperluan_sks" name="keperluan_sks" value="{{ old('keperluan_sks') }}" maxlength="160">
                </div>

                <div class="inline-actions">
                    <button class="button button-primary" type="submit">Simpan RME dan teruskan</button>
                    <a class="button button-secondary" href="{{ route('rekam-medis.index') }}">Batal</a>
                </div>
            </form>
        </section>
    </div>
@endsection
