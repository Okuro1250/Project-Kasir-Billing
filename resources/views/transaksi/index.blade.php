@extends('layouts.app')

@section('title', 'Tagihan Pasien - Kasir Billing')

@section('page-title', 'Tagihan Pasien')

@section('content')
    <div class="page-stack">
        <div class="page-heading">
            <div>
                <h2>Tagihan dan Pembayaran</h2>
                <p>Terima tagihan dari RME, perbarui rincian biaya, lalu catat pembayaran pasien.</p>
            </div>
            <span class="status-badge status-sebagian">{{ $jumlahAntrean }} tagihan belum lunas</span>
        </div>

        <section class="panel">
            <div class="panel-heading">
                <h2>Buat tagihan pasien</h2>
            </div>
            <form method="POST" action="{{ route('transaksi.store') }}" class="field-grid">
                @csrf
                <div class="field">
                    <label for="pasien_id">Pasien</label>
                    <select name="pasien_id" id="pasien_id" required>
                        <option value="">Pilih pasien</option>
                        @foreach ($pasienList as $pasien)
                            <option value="{{ $pasien->id }}" @selected(old('pasien_id') == $pasien->id)>
                                {{ $pasien->nama_pasien }} — {{ $pasien->no_rm }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="field">
                    <label for="catatan">Catatan tagihan <span class="muted">(opsional)</span></label>
                    <input id="catatan" name="catatan" value="{{ old('catatan') }}" maxlength="500" placeholder="Contoh: pemeriksaan umum">
                </div>
                <div class="inline-actions">
                    <button class="button button-primary" type="submit">Buat tagihan</button>
                    <a class="button button-secondary" href="{{ route('rekam-medis.index') }}">Lihat antrean RME</a>
                    <a class="button button-secondary" href="{{ route('pasien.create') }}">Daftarkan pasien</a>
                </div>
            </form>
        </section>

        <section class="panel">
            <div class="panel-heading">
                <h2>Antrean tagihan</h2>
                <a href="{{ route('transaksi.riwayat') }}">Buka riwayat transaksi</a>
            </div>
            <form method="GET" action="{{ route('transaksi.index') }}" class="search-form">
                <div class="field">
                    <label for="q">Cari transaksi atau pasien</label>
                    <input id="q" name="q" value="{{ $q }}" placeholder="Kode transaksi, nama, No. RM, atau NIM">
                </div>
                @if ($showAll)
                    <input type="hidden" name="semua" value="1">
                @endif
                <button class="button button-secondary" type="submit">Cari</button>
                @if ($showAll)
                    <a class="button button-secondary" href="{{ route('transaksi.index') }}">Tagihan aktif</a>
                @else
                    <a class="button button-secondary" href="{{ route('transaksi.index', ['semua' => 1]) }}">Semua tagihan</a>
                @endif
            </form>

            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr>
                            <th>Kode / Tanggal</th>
                            <th>Pasien</th>
                            <th>Total</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($antrean as $item)
                            <tr class="{{ $activeTransaksi?->id === $item->id ? 'is-selected' : '' }}">
                                <td>
                                    <strong>{{ $item->kode_transaksi }}</strong><br>
                                    <span class="muted">{{ $item->tanggal_transaksi?->format('d/m/Y H:i') ?? '-' }}</span>
                                </td>
                                <td>
                                    {{ $item->pasien?->nama_pasien ?? 'Pasien tidak tersedia' }}<br>
                                    <span class="muted">{{ $item->pasien?->no_rm ?? '-' }}</span>
                                </td>
                                <td>Rp {{ number_format((float) $item->total_akhir, 0, ',', '.') }}</td>
                                <td><span class="status-badge {{ $item->status_badge_class }}">{{ $item->status_label }}</span></td>
                                <td>
                                    <a href="{{ route('transaksi.index', ['selected' => $item->id, 'semua' => $showAll ? 1 : null]) }}">Buka</a>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty-state">Belum ada tagihan pada antrean ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        @if ($activeTransaksi)
            <section class="panel page-stack">
                <div class="page-heading">
                    <div>
                        <h2>{{ $activeTransaksi->kode_transaksi }}</h2>
                        <p>{{ $activeTransaksi->pasien?->nama_pasien }} · No. RM {{ $activeTransaksi->pasien?->no_rm ?? '-' }}</p>
                    </div>
                    <div class="stacked-actions">
                        <span class="status-badge {{ $activeTransaksi->status_badge_class }}">{{ $activeTransaksi->status_label }}</span>
                        <a class="button button-secondary" href="{{ route('transaksi.show', $activeTransaksi) }}">Detail</a>
                    </div>
                </div>

                @if ($activeTransaksi->rekamMedis)
                    <div class="alert alert-success">
                        Tagihan terkait RME
                        <a href="{{ route('rekam-medis.show', $activeTransaksi->rekamMedis) }}">
                            {{ $activeTransaksi->rekamMedis->no_kunjungan }}
                        </a>
                        · {{ $activeTransaksi->rekamMedis->poli_tujuan }}
                    </div>
                @endif

                <div class="summary-grid">
                    <div class="summary-card"><span>Subtotal</span><strong>Rp {{ number_format((float) $activeTransaksi->subtotal_biaya, 0, ',', '.') }}</strong></div>
                    <div class="summary-card"><span>Diskon</span><strong>Rp {{ number_format((float) $activeTransaksi->nominal_diskon, 0, ',', '.') }}</strong></div>
                    <div class="summary-card is-total"><span>Total tagihan</span><strong>Rp {{ number_format((float) $activeTransaksi->total_akhir, 0, ',', '.') }}</strong></div>
                    <div class="summary-card"><span>Sisa tagihan</span><strong>Rp {{ number_format((float) $activeTransaksi->sisa_tunggakan, 0, ',', '.') }}</strong></div>
                </div>

                <div>
                    <div class="panel-heading">
                        <h2>Rincian tagihan</h2>
                    </div>
                    <div class="table-wrap">
                        <table class="data-table">
                            <thead>
                                <tr><th>Item</th><th>Jenis</th><th>Jumlah</th><th>Harga</th><th>Subtotal</th><th></th></tr>
                            </thead>
                            <tbody>
                                @forelse ($activeTransaksi->detailTransaksi as $detail)
                                    <tr>
                                        <td>{{ $detail->nama_item }}</td>
                                        <td>{{ $detail->jenis_label }}</td>
                                        <td>{{ $detail->jumlah }}</td>
                                        <td>Rp {{ number_format((float) $detail->harga_satuan, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format((float) $detail->subtotal, 0, ',', '.') }}</td>
                                        <td>
                                            @if ($activeTransaksi->pembayaran->where('status_pembayaran', 'berhasil')->isEmpty())
                                                <form method="POST" action="{{ route('transaksi.item.destroy', [$activeTransaksi, $detail]) }}">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button class="button button-danger" type="submit">Hapus</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="6" class="empty-state">Belum ada item. Tambahkan layanan untuk menghitung total tagihan.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                @if ($activeTransaksi->status_pembayaran !== 'lunas')
                    <form method="POST" action="{{ route('transaksi.item.store', $activeTransaksi) }}" class="field-grid">
                        @csrf
                        <div class="field">
                            <label for="layanan_id">Tambah layanan / obat / SKS</label>
                            <select id="layanan_id" name="layanan_id" required>
                                <option value="">Pilih item</option>
                                @foreach ($layananList as $layanan)
                                    <option value="{{ $layanan->id }}">
                                        {{ $layanan->nama_layanan }} · {{ $layanan->jenis_label }} · Rp {{ number_format((float) $layanan->tarif_layanan, 0, ',', '.') }}
                                        @if ($layanan->jenis_item === 'obat' && $layanan->stok !== null)
                                            (stok {{ $layanan->stok }})
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="field">
                            <label for="jumlah">Jumlah</label>
                            <input id="jumlah" name="jumlah" type="number" min="1" max="100" value="1" required>
                        </div>
                        <div class="inline-actions">
                            <button class="button button-primary" type="submit">Tambah item & hitung total</button>
                        </div>
                    </form>

                    @if ($diskonList->isNotEmpty())
                        <form method="POST" action="{{ route('transaksi.diskon', $activeTransaksi) }}" class="inline-form">
                            @csrf
                            @method('PATCH')
                            <div class="field">
                                <label for="diskon_id">Diskon</label>
                                <select name="diskon_id" id="diskon_id">
                                    <option value="">Tanpa diskon</option>
                                    @foreach ($diskonList as $diskon)
                                        <option value="{{ $diskon->id }}" @selected($activeTransaksi->diskon_id === $diskon->id)>
                                            {{ $diskon->nama_diskon }} — {{ $diskon->label_nilai }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <button class="button button-secondary" type="submit">Terapkan diskon</button>
                        </form>
                    @endif

                    @if ($activeTransaksi->detailTransaksi->isNotEmpty())
                        <form method="POST" action="{{ route('pembayaran.store', $activeTransaksi) }}" class="field-grid">
                            @csrf
                            <div class="field">
                                <label for="metode_pembayaran_id">Metode pembayaran</label>
                                <select id="metode_pembayaran_id" name="metode_pembayaran_id" data-payment-method required>
                                    @forelse ($metodeList as $metode)
                                        <option value="{{ $metode->id }}" data-is-tunai="{{ $metode->isTunai() ? '1' : '0' }}">
                                            {{ $metode->nama_metode }}
                                        </option>
                                    @empty
                                        <option value="">Belum ada metode pembayaran aktif</option>
                                    @endforelse
                                </select>
                            </div>
                            <div class="field">
                                <label for="nominal_bayar">Uang diterima / nominal dibayar</label>
                                <input
                                    id="nominal_bayar"
                                    name="nominal_bayar"
                                    type="number"
                                    min="0"
                                    step="1"
                                    value="{{ old('nominal_bayar') }}"
                                    data-payment-amount
                                    data-remaining="{{ (float) $activeTransaksi->sisa_tunggakan }}"
                                    required
                                >
                                <span class="field-hint">Sisa tagihan: Rp {{ number_format((float) $activeTransaksi->sisa_tunggakan, 0, ',', '.') }}</span>
                            </div>
                            <div class="payment-preview">
                                <span>Kembalian tunai</span>
                                <strong data-payment-change>Rp 0</strong>
                            </div>
                            <div class="field">
                                <label for="referensi_non_tunai">Nomor referensi <span class="muted">(opsional)</span></label>
                                <input id="referensi_non_tunai" name="referensi_non_tunai" maxlength="100" placeholder="Nomor referensi transfer / QR">
                            </div>
                            <div class="inline-actions">
                                <button class="button button-primary" type="submit" @disabled($metodeList->isEmpty())>Catat pembayaran</button>
                            </div>
                        </form>
                    @endif
                @endif

                <div>
                    <div class="panel-heading"><h2>Riwayat pembayaran</h2></div>
                    <div class="table-wrap">
                        <table class="data-table">
                            <thead><tr><th>Kode / Waktu</th><th>Metode</th><th>Diterima</th><th>Diterapkan</th><th>Kembalian</th><th>Status</th><th></th></tr></thead>
                            <tbody>
                                @forelse ($activeTransaksi->pembayaran as $pembayaran)
                                    <tr>
                                        <td>{{ $pembayaran->kode_pembayaran }}<br><span class="muted">{{ $pembayaran->tanggal_pembayaran?->format('d/m/Y H:i') }}</span></td>
                                        <td>{{ $pembayaran->metodePembayaran?->nama_metode ?? '-' }}</td>
                                        <td>Rp {{ number_format((float) $pembayaran->nominal_bayar, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format((float) $pembayaran->nominal_diterapkan, 0, ',', '.') }}</td>
                                        <td>Rp {{ number_format((float) $pembayaran->kembalian, 0, ',', '.') }}</td>
                                        <td>{{ ucfirst($pembayaran->status_pembayaran) }}</td>
                                        <td>
                                            @if (auth()->user()->role === 'admin' && $pembayaran->status_pembayaran === 'berhasil')
                                                <form method="POST" action="{{ route('pembayaran.batal', $pembayaran) }}">
                                                    @csrf
                                                    @method('PATCH')
                                                    <button class="button button-danger" type="submit">Batalkan</button>
                                                </form>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr><td colspan="7" class="empty-state">Belum ada pembayaran untuk tagihan ini.</td></tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </section>
        @endif
    </div>
@endsection
