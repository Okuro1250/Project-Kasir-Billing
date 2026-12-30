@extends('layouts.app')

@section('title', 'Kasir dan Tagihan')
@section('page-title', 'Kasir dan Tagihan Pasien')

@section('content')
    <section class="content-card">
        <h2>Buat tagihan</h2>
        <form method="POST" action="{{ route('transaksi.store') }}" class="form-grid">
            @csrf
            <label class="field">Pasien
                <select name="pasien_id" required>
                    <option value="">Pilih pasien</option>
                    @foreach ($pasienList as $pasien)
                        <option value="{{ $pasien->id }}">{{ $pasien->no_rm }} — {{ $pasien->nama_pasien }}</option>
                    @endforeach
                </select>
            </label>
            <label class="field">Diskon (opsional)
                <select name="diskon_id">
                    <option value="">Tanpa diskon manual</option>
                    @foreach ($diskonList as $diskon)
                        <option value="{{ $diskon->id }}">{{ $diskon->nama_diskon }} ({{ $diskon->label_nilai }})</option>
                    @endforeach
                </select>
            </label>
            <label class="field">Catatan
                <input name="catatan" maxlength="500">
            </label>
            <button class="button" type="submit">Buat tagihan</button>
        </form>
    </section>

    <section class="content-card">
        <form method="GET" action="{{ route('transaksi.index') }}" class="form-grid">
            <label class="field">Cari transaksi atau pasien
                <input name="q" value="{{ $q }}" placeholder="Kode, nama, No. RM, NIM">
            </label>
            <label class="field">Tampilkan
                <select name="semua">
                    <option value="0" @selected(! $showAll)>Tagihan belum lunas</option>
                    <option value="1" @selected($showAll)>Semua transaksi</option>
                </select>
            </label>
            <button class="button button-secondary" type="submit">Cari</button>
        </form>
        <h2>Antrean tagihan ({{ $jumlahAntrean }})</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Kode</th><th>Pasien</th><th>Status</th><th>Sisa</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($antrean as $transaksi)
                        <tr>
                            <td>{{ $transaksi->kode_transaksi }}</td>
                            <td>{{ $transaksi->pasien?->nama_pasien ?? '-' }}</td>
                            <td>{{ $transaksi->status_label }}</td>
                            <td>Rp {{ number_format((float) $transaksi->sisa_tunggakan, 0, ',', '.') }}</td>
                            <td><a class="button button-secondary" href="{{ route('transaksi.index', ['selected' => $transaksi->id, 'semua' => $showAll ? 1 : 0]) }}">Pilih</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Tidak ada tagihan yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    @if ($activeTransaksi)
        <section class="content-card">
            <h2>{{ $activeTransaksi->kode_transaksi }} — {{ $activeTransaksi->pasien?->nama_pasien }}</h2>
            <p>Status: {{ $activeTransaksi->status_label }} | Total: Rp {{ number_format((float) $activeTransaksi->total_biaya, 0, ',', '.') }} | Sisa: Rp {{ number_format((float) $activeTransaksi->sisa_tunggakan, 0, ',', '.') }}</p>

            <form method="POST" action="{{ route('transaksi.item.store', $activeTransaksi) }}" class="form-grid">
                @csrf
                <label class="field">Layanan / obat
                    <select name="layanan_id" required>
                        <option value="">Pilih item</option>
                        @foreach ($layananList as $layanan)
                            <option value="{{ $layanan->id }}">{{ $layanan->nama_layanan }} — Rp {{ number_format((float) $layanan->tarif_layanan, 0, ',', '.') }}@if ($layanan->jenis_item === 'obat') (stok {{ $layanan->stok ?? 'tidak terbatas' }})@endif</option>
                        @endforeach
                    </select>
                </label>
                <label class="field">Jumlah<input name="jumlah" type="number" min="1" max="100" value="1" required></label>
                <button class="button" type="submit">Tambah item</button>
            </form>

            <div class="table-wrap">
                <table>
                    <thead><tr><th>Item</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($activeTransaksi->detailTransaksi as $detail)
                            <tr>
                                <td>{{ $detail->nama_item }}</td><td>{{ $detail->jumlah }}</td>
                                <td>Rp {{ number_format((float) $detail->harga_satuan, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}</td>
                                <td>
                                    <form method="POST" action="{{ route('transaksi.item.destroy', [$activeTransaksi, $detail]) }}">
                                        @csrf @method('DELETE')
                                        <button class="button button-secondary" type="submit">Hapus item</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5">Belum ada item.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <form method="POST" action="{{ route('transaksi.diskon', $activeTransaksi) }}" class="form-grid">
                @csrf @method('PATCH')
                <label class="field">Aturan diskon
                    <select name="diskon_id">
                        <option value="">Tanpa diskon</option>
                        @foreach ($diskonList as $diskon)
                            <option value="{{ $diskon->id }}" @selected($activeTransaksi->diskon_id === $diskon->id)>{{ $diskon->nama_diskon }}</option>
                        @endforeach
                    </select>
                </label>
                <button class="button button-secondary" type="submit">Terapkan diskon</button>
            </form>

            <h3>Proses pembayaran</h3>
            @if ($metodeList->isNotEmpty())
                <form method="POST" action="{{ route('pembayaran.store', $activeTransaksi) }}" class="form-grid">
                    @csrf
                    <label class="field">Metode
                        <select name="metode_pembayaran_id" required>
                            <option value="">Pilih metode</option>
                            @foreach ($metodeList as $metode)
                                <option value="{{ $metode->id }}">{{ $metode->nama_metode }}</option>
                            @endforeach
                        </select>
                    </label>
                    <label class="field">Nominal dibayar<input name="nominal_bayar" type="number" min="0" step="0.01" required></label>
                    <label class="field">Referensi non-tunai<input name="referensi_non_tunai" maxlength="100"></label>
                    <button class="button" type="submit">Simpan pembayaran</button>
                </form>
            @else
                <p>Admin perlu menambahkan metode pembayaran sebelum transaksi dapat dibayar.</p>
            @endif
            <p><a class="button button-secondary" href="{{ route('transaksi.struk', $activeTransaksi) }}">Cetak struk</a></p>
        </section>
    @endif
@endsection
