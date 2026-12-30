<div class="form-grid">
    <label class="field">Nama diskon<input name="nama_diskon" value="{{ old('nama_diskon', $diskon?->nama_diskon) }}" maxlength="120" required></label>
    <label class="field">Kategori
        <select name="kategori_diskon" required>
            @foreach (['persen', 'nominal'] as $kategori)
                <option value="{{ $kategori }}" @selected(old('kategori_diskon', $diskon?->kategori_diskon) === $kategori)>{{ ucfirst($kategori) }}</option>
            @endforeach
        </select>
    </label>
    <label class="field">Nilai<input type="number" min="0" step="0.01" name="nilai_diskon" value="{{ old('nilai_diskon', $diskon?->nilai_diskon ?? 0) }}" required></label>
    <label class="field">Target warga
        <select name="target_warga">
            <option value="">Semua</option>
            @foreach (['mahasiswa_unisa', 'sivitas_unisa', 'umum'] as $warga)
                <option value="{{ $warga }}" @selected(old('target_warga', $diskon?->target_warga) === $warga)>{{ str_replace('_', ' ', ucfirst($warga)) }}</option>
            @endforeach
        </select>
    </label>
    <label class="field">Status
        <select name="status_diskon" required>
            @foreach (['aktif', 'nonaktif'] as $status)
                <option value="{{ $status }}" @selected(old('status_diskon', $diskon?->status_diskon ?? 'aktif') === $status)>{{ ucfirst($status) }}</option>
            @endforeach
        </select>
    </label>
</div>
<label><input type="checkbox" name="berlaku_untuk_sks" value="1" @checked(old('berlaku_untuk_sks', $diskon?->berlaku_untuk_sks))> Berlaku untuk SKS</label>
<label class="field">Keterangan<textarea name="keterangan" maxlength="500">{{ old('keterangan', $diskon?->keterangan) }}</textarea></label>
