@php($service = $layanan ?? null)

<div class="field-grid">
    <div class="field">
        <label for="kode_layanan">Kode item</label>
        <input id="kode_layanan" name="kode_layanan" value="{{ old('kode_layanan', $service?->kode_layanan) }}" maxlength="30" required>
    </div>
    <div class="field">
        <label for="nama_layanan">Nama item</label>
        <input id="nama_layanan" name="nama_layanan" value="{{ old('nama_layanan', $service?->nama_layanan) }}" maxlength="120" required>
    </div>
    <div class="field">
        <label for="jenis_item">Jenis item</label>
        <select id="jenis_item" name="jenis_item" required>
            @foreach (['konsultasi' => 'Konsultasi', 'tindakan' => 'Tindakan medis', 'obat' => 'Obat', 'sks' => 'Surat keterangan sehat'] as $value => $label)
                <option value="{{ $value }}" @selected(old('jenis_item', $service?->jenis_item ?? 'konsultasi') === $value)>{{ $label }}</option>
            @endforeach
        </select>
    </div>
    <div class="field">
        <label for="tarif_layanan">Tarif (Rp)</label>
        <input id="tarif_layanan" name="tarif_layanan" type="number" min="0" step="0.01" value="{{ old('tarif_layanan', $service?->tarif_layanan) }}" required>
    </div>
    <div class="field">
        <label for="satuan">Satuan <span class="muted">(opsional)</span></label>
        <input id="satuan" name="satuan" value="{{ old('satuan', $service?->satuan) }}" maxlength="30" placeholder="Contoh: tablet, tindakan">
    </div>
    <div class="field">
        <label for="stok">Stok obat <span class="muted">(kosongkan jika tidak dibatasi)</span></label>
        <input id="stok" name="stok" type="number" min="0" value="{{ old('stok', $service?->stok) }}">
    </div>
    <div class="field">
        <label for="deskripsi_layanan">Deskripsi</label>
        <textarea id="deskripsi_layanan" name="deskripsi_layanan" maxlength="500">{{ old('deskripsi_layanan', $service?->deskripsi_layanan) }}</textarea>
    </div>
</div>
<label class="checkbox-row">
    <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $service?->is_active ?? true))>
    <span>Aktif dan dapat ditambahkan ke tagihan</span>
</label>
