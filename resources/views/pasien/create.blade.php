@extends('layouts.app')
@section('title', 'Pendaftaran Pasien')
@section('page-title', 'Pendaftaran Pasien')

@section('content')
    <section class="content-card">
        <form method="POST" action="{{ route('pasien.store') }}">
            @csrf
            <div class="form-grid">
                <label class="field">Nomor rekam medis<input name="no_rm" value="{{ old('no_rm', $nextRm) }}" maxlength="30" required></label>
                <label class="field">NIM / KTM<input name="nim_ktm" value="{{ old('nim_ktm') }}" maxlength="40"></label>
                <label class="field">Nama lengkap<input name="nama_pasien" value="{{ old('nama_pasien') }}" maxlength="120" required></label>
                <label class="field">Jenis kelamin
                    <select name="jenis_kelamin" required>
                        <option value="">Pilih</option>
                        @foreach (['Laki-laki', 'Perempuan'] as $jenis)
                            <option value="{{ $jenis }}" @selected(old('jenis_kelamin') === $jenis)>{{ $jenis }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="field">Tanggal lahir<input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir') }}"></label>
                <label class="field">Nomor telepon<input name="no_telepon" value="{{ old('no_telepon') }}" maxlength="30"></label>
                <label class="field">Status warga
                    <select name="status_warga" required>
                        @foreach (['mahasiswa_unisa' => 'Mahasiswa UNISA (DSM)', 'sivitas_unisa' => 'Sivitas UNISA (DSM)', 'umum' => 'Umum / Non-UNISA'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status_warga', 'umum') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="field">Poli tujuan<input name="poli_tujuan" value="{{ old('poli_tujuan') }}" maxlength="60" required></label>
            </div>
            <label class="field">Alamat<textarea name="alamat" maxlength="500">{{ old('alamat') }}</textarea></label>
            <button class="button" type="submit">Simpan pasien</button>
            <a class="button button-secondary" href="{{ route('pasien.index') }}">Batal</a>
        </form>
    </section>
@endsection
