@extends('layouts.app')

@section('title', 'Antrean Resep')
@section('page-title', 'Antrean Resep Farmasi')

@section('content')
    @if (auth()->user()->role !== 'kasir')
        <section class="content-card">
            <h2>Masukkan resep dari kunjungan</h2>
            <form method="POST" action="{{ route('antrian.resep.store') }}">
                @csrf
                <label class="field">Kunjungan
                    <select name="rekam_medis_id" required>
                        <option value="">Pilih kunjungan</option>
                        @foreach ($rekamMedisList as $kunjungan)
                            <option value="{{ $kunjungan->id }}">{{ $kunjungan->no_kunjungan }} — {{ $kunjungan->pasien->nama_pasien }}</option>
                        @endforeach
                    </select>
                </label>
                <div id="resep-items">
                    <div class="form-grid resep-item">
                        <label class="field">Obat
                            <select name="items[0][layanan_id]" required>
                                <option value="">Pilih obat</option>
                                @foreach ($obatList as $obat)
                                    <option value="{{ $obat->id }}">{{ $obat->nama_layanan }} (stok {{ $obat->stok ?? 'tidak terbatas' }})</option>
                                @endforeach
                            </select>
                        </label>
                        <label class="field">Dosis<input name="items[0][dosis]" maxlength="100"></label>
                        <label class="field">Frekuensi<input name="items[0][frekuensi]" maxlength="100"></label>
                        <label class="field">Durasi<input name="items[0][durasi]" maxlength="100"></label>
                        <label class="field">Jumlah<input name="items[0][jumlah]" type="number" min="1" max="1000" value="1" required></label>
                        <label class="field">Instruksi<input name="items[0][instruksi]" maxlength="500"></label>
                    </div>
                </div>
                <label class="field">Catatan resep<input name="catatan" maxlength="500"></label>
                <p><button class="button button-secondary" type="button" id="add-resep-item">Tambah obat</button></p>
                <button class="button" type="submit">Buat antrean resep</button>
            </form>
        </section>
    @endif

    <section class="content-card">
        <p><a class="button button-secondary" href="{{ route('antrian.index') }}">Kembali ke antrean klinik</a></p>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nomor</th><th>Pasien / kunjungan</th><th>Obat</th><th>Status / riwayat</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($antrianResep as $item)
                        <tr>
                            <td>{{ $item->nomor_antrian }}</td>
                            <td>{{ $item->pasien->nama_pasien }}<br>{{ $item->rekamMedis->no_kunjungan }}</td>
                            <td>
                                @foreach ($item->resep->itemResep as $resepItem)
                                    <div>{{ $resepItem->nama_obat }} × {{ $resepItem->jumlah }} — {{ $resepItem->dosis }}</div>
                                @endforeach
                            </td>
                            <td>
                                {{ $item->status->nama_status }}
                                @foreach ($item->riwayatStatus as $riwayat)
                                    <div>{{ $riwayat->berubah_pada->format('H:i') }} — {{ $riwayat->statusSesudah->nama_status }}</div>
                                @endforeach
                            </td>
                            <td>
                                @if (auth()->user()->role !== 'kasir' && ! $item->status->is_final)
                                    <form method="POST" action="{{ route('antrian.resep.status', $item) }}" class="inline-form">
                                        @csrf @method('PATCH')
                                        <select name="status_id" required>
                                            @foreach ($statuses as $status)
                                                @if (! $status->is_final || $status->kode === 'batal')
                                                    <option value="{{ $status->id }}" @selected($item->status_id === $status->id)>{{ $status->nama_status }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <button class="button button-secondary" type="submit">Perbarui</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Belum ada antrean resep hari ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    <script>
        document.getElementById('add-resep-item')?.addEventListener('click', () => {
            const container = document.getElementById('resep-items');
            const template = container.querySelector('.resep-item');
            const clone = template.cloneNode(true);
            const index = container.querySelectorAll('.resep-item').length;
            clone.querySelectorAll('[name]').forEach((input) => {
                input.name = input.name.replace(/items\[\d+\]/, `items[${index}]`);
                if (input.tagName === 'SELECT') {
                    input.selectedIndex = 0;
                } else {
                    input.value = input.name.endsWith('[jumlah]') ? '1' : '';
                }
            });
            container.appendChild(clone);
        });
    </script>
@endsection
