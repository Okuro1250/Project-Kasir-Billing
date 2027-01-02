@php($patient = $pasien ?? null)

<div class="field-grid">
    <div class="field">
        <label for="no_rm">No. Rekam Medis</label>
        <input id="no_rm" name="no_rm" value="{{ old('no_rm', $patient?->no_rm ?? $nextRm ?? '') }}" maxlength="30" required>
    </div>
    <div class="field">
        <label for="nama_pasien">Nama lengkap</label>
        <input id="nama_pasien" name="nama_pasien" value="{{ old('nama_pasien', $patient?->nama_pasien) }}" maxlength="120" required>
    </div>
    <div class="field">
        <label for="nim_ktm">NIM / KTM <span class="muted">(opsional)</span></label>
        <input id="nim_ktm" name="nim_ktm" value="{{ old('nim_ktm', $patient?->nim_ktm) }}" maxlength="40">
    </div>
    <div class="field">
        <label for="jenis_kelamin">Jenis kelamin</label>
        <select id="jenis_kelamin" name="jenis_kelamin" required>
            <option value="">Pilih jenis kelamin</option>
            @foreach (['Laki-laki', 'Perempuan'] as $gender)
                <option value="{{ $gender }}" @selected(old('jenis_kelamin', $patient?->jenis_kelamin) === $gender)>{{ $gender }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label for="tanggal_lahir">Tanggal lahir</label>
        <input id="tanggal_lahir" name="tanggal_lahir" type="date" value="{{ old('tanggal_lahir', $patient?->tanggal_lahir?->format('Y-m-d')) }}">
    </div>
    <div class="field">
        <label for="no_telepon">Nomor telepon</label>
        <input id="no_telepon" name="no_telepon" value="{{ old('no_telepon', $patient?->no_telepon) }}" maxlength="30">
    </div>
    <div class="field">
        <label for="status_warga">Status warga</label>
        <select id="status_warga" name="status_warga" required>
            @foreach (['mahasiswa_unisa' => 'Mahasiswa UNISA', 'sivitas_unisa' => 'Sivitas UNISA', 'umum' => 'Umum / Non-UNISA'] as $value => $label)
                <option value="{{ $value }}" @selected(old('status_warga', $patient?->status_warga ?? 'umum') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label for="poli_tujuan">Poli tujuan</label>
        <input id="poli_tujuan" name="poli_tujuan" value="{{ old('poli_tujuan', $patient?->poli_tujuan) }}" maxlength="60" required>
    </div>
    <div class="field">
        <label for="alamat">Alamat</label>
        <textarea id="alamat" name="alamat" maxlength="500">{{ old('alamat', $patient?->alamat) }}</textarea>
    </div>
</div>
