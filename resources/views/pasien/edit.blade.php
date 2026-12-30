@extends('layouts.app')
@section('title', 'Edit Pasien')
@section('page-title', 'Edit Pasien')

@section('content')
    <section class="content-card">
        <form method="POST" action="{{ route('pasien.update', $pasien) }}">
            @csrf @method('PUT')
            <div class="form-grid">
                <label class="field">Nomor rekam medis<input name="no_rm" value="{{ old('no_rm', $pasien->no_rm) }}" maxlength="30" required></label>
                <label class="field">NIM / KTM<input name="nim_ktm" value="{{ old('nim_ktm', $pasien->nim_ktm) }}" maxlength="40"></label>
                <label class="field">Nama lengkap<input name="nama_pasien" value="{{ old('nama_pasien', $pasien->nama_pasien) }}" maxlength="120" required></label>
                <label class="field">Jenis kelamin
                    <select name="jenis_kelamin" required>
                        @foreach (['Laki-laki', 'Perempuan'] as $jenis)
                            <option value="{{ $jenis }}" @selected(old('jenis_kelamin', $pasien->jenis_kelamin) === $jenis)>{{ $jenis }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="field">Tanggal lahir<input type="date" name="tanggal_lahir" value="{{ old('tanggal_lahir', $pasien->tanggal_lahir?->toDateString()) }}"></label>
                <label class="field">Nomor telepon<input name="no_telepon" value="{{ old('no_telepon', $pasien->no_telepon) }}" maxlength="30"></label>
                <label class="field">Status warga
                    <select name="status_warga" required>
                        @foreach (['mahasiswa_unisa' => 'Mahasiswa UNISA (DSM)', 'sivitas_unisa' => 'Sivitas UNISA (DSM)', 'umum' => 'Umum / Non-UNISA'] as $value => $label)
                            <option value="{{ $value }}" @selected(old('status_warga', $pasien->status_warga) === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="field">Poli tujuan<input name="poli_tujuan" value="{{ old('poli_tujuan', $pasien->poli_tujuan) }}" maxlength="60" required></label>
            </div>
            <label class="field">Alamat<textarea name="alamat" maxlength="500">{{ old('alamat', $pasien->alamat) }}</textarea></label>
            <button class="button" type="submit">Simpan perubahan</button>
        </form>
    </section>
@endsection
