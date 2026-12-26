@extends('layouts.app')
@section('title', 'Transaksi Kasir')
@section('page-title', 'Transaksi Kasir')
@section('page-subtitle', 'Kelola tagihan, verifikasi diskon DSM, SKS, dan pembayaran pasien')

@section('topbar-actions')
    <button class="btn btn-dsm btn-sm px-3" data-bs-toggle="modal" data-bs-target="#modalTrxBaru">
        <i class="bi bi-plus-lg me-1"></i> Tagihan Baru
    </button>
@endsection

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex align-items-center gap-2">
        <span class="rounded-circle bg-success d-inline-block" style="width:9px;height:9px;"></span>
        <span class="fw-semibold small">Loket kasir aktif</span>
        <span class="text-muted small">&bull; {{ $jumlahAntrean }} pasien menunggu / belum lunas</span>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('transaksi.index', ['q' => $q]) }}" class="btn btn-sm {{ ! $showAll ? 'btn-dsm' : 'btn-dsm-outline' }}">Antrean Aktif</a>
        <a href="{{ route('transaksi.index', ['semua' => 1, 'q' => $q]) }}" class="btn btn-sm {{ $showAll ? 'btn-dsm' : 'btn-dsm-outline' }}">Semua Hari Ini</a>
    </div>
</div>

<div class="pos-grid">
    <!-- KOLOM 1: ANTREAN PEMBAYARAN -->
    <div class="dsm-card p-3 pos-col-queue">
        <div class="d-flex justify-content-between align-items-center mb-2">
            <h2 class="h6 fw-bold mb-0">Antrean Pembayaran</h2>
            <span class="dsm-badge badge-dsm">{{ $antrean->count() }} transaksi</span>
        </div>

        <form method="GET" action="{{ route('transaksi.index') }}" class="mb-3">
            @if($showAll)<input type="hidden" name="semua" value="1">@endif
            <div class="input-group input-group-sm">
                <span class="input-group-text bg-white border-end-0"><i class="bi bi-search text-muted"></i></span>
                <input type="text" name="q" value="{{ $q }}" class="form-control border-start-0" placeholder="Cari nama, no RM, NIM, kode...">
            </div>
        </form>

        <div class="pos-queue-list">
            @php
                $avatarPalette = ['dsm-avatar-green', 'dsm-avatar-amber', 'dsm-avatar-blue', 'dsm-avatar-purple'];
            @endphp
            @forelse($antrean as $idx => $item)
                <a href="{{ route('transaksi.index', array_filter(['selected' => $item->id, 'semua' => $showAll ? 1 : null, 'q' => $q ?: null])) }}"
                   class="pos-queue-item {{ $activeTransaksi && $activeTransaksi->id === $item->id ? 'active' : '' }}">
                    <div class="d-flex gap-2 align-items-start">
                        <div class="dsm-avatar-sm {{ $avatarPalette[$idx % 4] }}">{{ $item->pasien?->inisial ?? 'PS' }}</div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="d-flex justify-content-between align-items-baseline gap-1">
                                <div class="fw-semibold text-truncate" style="font-size:13.5px">{{ $item->pasien?->nama_pasien }}</div>
                                <span class="text-muted" style="font-size:11px">{{ $item->tanggal_transaksi->format('H:i') }}</span>
                            </div>
                            <div class="text-muted" style="font-size:11.5px">{{ $item->pasien?->no_rm }}</div>
                            <div class="d-flex justify-content-between align-items-center mt-2">
                                <span class="dsm-badge {{ $item->status_badge_class }}">{{ $item->status_label }}</span>
                                <span class="fw-bold small">Rp {{ number_format($item->status_pembayaran === 'lunas' ? $item->total_biaya : $item->sisa_tunggakan, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>
                </a>
            @empty
                <div class="text-center text-muted py-5 small">
                    <i class="bi bi-inbox fs-2 d-block mb-2 opacity-50"></i>
                    Belum ada antrean pembayaran.<br>Klik <strong>Tagihan Baru</strong> untuk memulai.
                </div>
            @endforelse
        </div>
    </div>

    <!-- KOLOM 2: DETAIL PASIEN & RINCIAN TAGIHAN -->
    <div class="dsm-card p-3">
        @if($activeTransaksi)
            <div class="d-flex justify-content-between align-items-start gap-2 mb-3">
                <div>
                    <div class="text-muted fw-semibold" style="font-size:11px;letter-spacing:.06em;text-transform:uppercase;">Detail Pasien</div>
                    <h2 class="h5 fw-bold mb-1">{{ $activeTransaksi->pasien?->nama_pasien }}</h2>
                    <div class="d-flex flex-wrap gap-1">
                        @if($activeTransaksi->pasien?->isWargaUnisa())
                            <span class="dsm-badge badge-dsm"><i class="bi bi-shield-check"></i> {{ $activeTransaksi->pasien->status_warga_label }}</span>
                        @else
                            <span class="dsm-badge status-menunggu">Pasien Umum</span>
                        @endif
                        <span class="dsm-badge {{ $activeTransaksi->status_badge_class }}">{{ $activeTransaksi->status_label }}</span>
                    </div>
                </div>
                <span class="dsm-pill-date fw-semibold small">{{ $activeTransaksi->kode_transaksi }}</span>
            </div>

            <div class="pos-info-box row g-2 mb-3 small">
                <div class="col-6 col-sm-3">
                    <div class="text-muted" style="font-size:11px">No. RM</div>
                    <div class="fw-semibold">{{ $activeTransaksi->pasien?->no_rm }}</div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="text-muted" style="font-size:11px">NIM / KTM</div>
                    <div class="fw-semibold">{{ $activeTransaksi->pasien?->nim_ktm ?: '-' }}</div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="text-muted" style="font-size:11px">Tgl Lahir</div>
                    <div class="fw-semibold">{{ $activeTransaksi->pasien?->tanggal_lahir?->translatedFormat('d M Y') ?? '-' }}</div>
                </div>
                <div class="col-6 col-sm-3">
                    <div class="text-muted" style="font-size:11px">Poli Tujuan</div>
                    <div class="fw-semibold">{{ $activeTransaksi->pasien?->poli_tujuan }}</div>
                </div>
            </div>

            <!-- Rincian Tagihan -->
            <div class="d-flex justify-content-between align-items-center mb-2">
                <div>
                    <div class="fw-bold">Rincian Tagihan</div>
                    <div class="text-muted" style="font-size:11.5px">Layanan, tindakan, obat, dan SKS pasien</div>
                </div>
                <button class="btn btn-sm btn-link text-success fw-semibold text-decoration-none p-0"
                        data-bs-toggle="modal" data-bs-target="#modalTambahItem">
                    + Tambah item
                </button>
            </div>

            <div class="border-top pt-2 mb-3">
                @forelse($activeTransaksi->detailTransaksi as $d)
                    <div class="d-flex align-items-center gap-2 py-2 border-bottom">
                        <div class="pos-item-icon icon-{{ $d->jenis_item }}">
                            @if($d->jenis_item === 'konsultasi')<i class="bi bi-heart-pulse"></i>
                            @elseif($d->jenis_item === 'tindakan')<i class="bi bi-clipboard2-pulse"></i>
                            @elseif($d->jenis_item === 'obat')<i class="bi bi-capsule"></i>
                            @else<i class="bi bi-file-earmark-check"></i>@endif
                        </div>
                        <div class="flex-grow-1 min-w-0">
                            <div class="fw-semibold small text-truncate">{{ $d->nama_item }}</div>
                            <div class="d-flex align-items-center gap-2 flex-wrap" style="font-size:11.5px">
                                <span class="text-muted">{{ $d->jenis_label }} &bull; {{ $d->jumlah }} &times; Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</span>
                                @if(! $d->kena_diskon)
                                    <span class="dsm-badge badge-sks">Tetap bayar (non-DSM)</span>
                                @elseif($activeTransaksi->nominal_diskon > 0)
                                    <span class="dsm-badge badge-dsm">Kena diskon</span>
                                @endif
                            </div>
                        </div>
                        <div class="text-end flex-shrink-0">
                            <div class="fw-semibold small">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</div>
                            @if($activeTransaksi->status_pembayaran !== 'lunas')
                            <form action="{{ route('transaksi.item.destroy', [$activeTransaksi, $d]) }}" method="POST" class="d-inline" onsubmit="return confirm('Hapus item ini?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-link btn-sm text-danger p-0 text-decoration-none" style="font-size:11px">Hapus</button>
                            </form>
                            @endif
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted small py-3">Belum ada item layanan. Klik <strong>+ Tambah item</strong>.</div>
                @endforelse
            </div>

            <!-- Pilih / Ubah Diskon DSM -->
            <form action="{{ route('transaksi.diskon', $activeTransaksi) }}" method="POST" class="pos-info-box mb-3">
                @csrf @method('PATCH')
                <label class="form-label small fw-semibold mb-1"><i class="bi bi-percent text-success me-1"></i>Diskon / Tanggungan DSM (FR-03)</label>
                <div class="d-flex gap-2">
                    <select name="diskon_id" class="form-select form-select-sm">
                        <option value="">-- Tanpa Diskon (Tarif Normal) --</option>
                        @foreach($diskonList as $dk)
                            <option value="{{ $dk->id }}" {{ $activeTransaksi->diskon_id == $dk->id ? 'selected' : '' }}>
                                {{ $dk->nama_diskon }} ({{ $dk->label_nilai }})
                            </option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-dsm-outline btn-sm px-3">Terapkan</button>
                </div>
                <div class="text-muted mt-1" style="font-size:11px">
                    Aturan DSM: Warga UNISA mendapat diskon 100% layanan &amp; obat (Rp 0), sedangkan biaya SKS tetap dibayar.
                </div>
            </form>

            <!-- Riwayat Pembayaran Transaksi Ini -->
            @if($activeTransaksi->pembayaran->count() > 0)
                <div class="small fw-semibold mb-1">Riwayat Pembayaran Transaksi Ini</div>
                <div class="border rounded-3 px-2 py-1 small">
                    @foreach($activeTransaksi->pembayaran as $p)
                        <div class="d-flex justify-content-between align-items-center py-1 {{ ! $loop->last ? 'border-bottom' : '' }}">
                            <div>
                                <span class="fw-semibold">{{ $p->metodePembayaran?->nama_metode }}</span>
                                <span class="text-muted">({{ $p->kode_pembayaran }} &bull; {{ $p->tanggal_pembayaran->format('d/m H:i') }})</span>
                                @if($p->status_pembayaran === 'dibatalkan')
                                    <span class="badge bg-secondary-subtle text-secondary ms-1">Batal</span>
                                @endif
                            </div>
                            <div class="fw-semibold">Rp {{ number_format($p->nominal_diterapkan, 0, ',', '.') }}</div>
                        </div>
                    @endforeach
                </div>
            @endif

            @if($activeTransaksi->pembayaran->where('status_pembayaran', 'berhasil')->isEmpty())
                <form action="{{ route('transaksi.destroy', $activeTransaksi) }}" method="POST" class="mt-3 text-end" onsubmit="return confirm('Hapus tagihan ini?')">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-link btn-sm text-danger text-decoration-none p-0"><i class="bi bi-trash me-1"></i>Hapus tagihan kosong/batal</button>
                </form>
            @endif
        @else
            <div class="text-center text-muted py-5">
                <i class="bi bi-receipt fs-1 d-block mb-2 opacity-25"></i>
                Pilih transaksi pada antrean di sebelah kiri atau buat <strong>Tagihan Baru</strong>.
            </div>
        @endif
    </div>

    <!-- KOLOM 3: PEMBAYARAN -->
    <div class="dsm-card p-3">
        @if($activeTransaksi)
            @php
                $sisa = (float) $activeTransaksi->sisa_tunggakan;
                $total = (float) $activeTransaksi->total_biaya;
                $isGratisDsm = $total == 0.0 && $activeTransaksi->detailTransaksi->count() > 0;
                $defaultMetode = $isGratisDsm
                    ? ($metodeList->firstWhere('kode', 'klaim_dsm') ?? $metodeList->first())
                    : ($metodeList->firstWhere('kode', 'tunai') ?? $metodeList->first());
                $quickNominal = $sisa > 0 ? $sisa : 0;
            @endphp

            <h2 class="h6 fw-bold mb-0">Pembayaran</h2>
            <div class="text-muted small mb-3">Pilih metode dan masukkan nominal</div>

            @if($activeTransaksi->status_pembayaran === 'lunas')
                <div class="pay-summary-box text-center py-4 mb-3">
                    <i class="bi bi-check-circle-fill text-success fs-1 d-block mb-2"></i>
                    <div class="fw-bold text-success fs-6">Transaksi Lunas</div>
                    <div class="small text-muted mt-1">Total Tagihan: Rp {{ number_format($total, 0, ',', '.') }}</div>
                    @if($total == 0)
                        <div class="small text-success fw-semibold mt-1">Ditanggung DSM UNISA (Rp 0)</div>
                    @endif
                </div>
                <div class="d-grid gap-2">
                    <a href="{{ route('transaksi.struk', $activeTransaksi) }}" target="_blank" class="btn btn-dsm py-2">
                        <i class="bi bi-printer me-1"></i> Cetak Struk / Kuitansi
                    </a>
                    @if($activeTransaksi->suratKeteranganSehat)
                        <a href="{{ route('sks.cetak', $activeTransaksi->suratKeteranganSehat) }}" target="_blank" class="btn btn-dsm-outline py-2">
                            <i class="bi bi-file-earmark-check me-1"></i> Cetak SKS
                        </a>
                    @elseif($activeTransaksi->hasSksItem())
                        <a href="{{ route('sks.index') }}" class="btn btn-dsm-outline py-2">
                            <i class="bi bi-patch-check me-1"></i> Kelola / Cetak SKS
                        </a>
                    @endif
                </div>
            @else
                <form action="{{ route('pembayaran.store', $activeTransaksi) }}" method="POST" id="posPayForm"
                      data-sisa="{{ $sisa }}" data-total="{{ $total }}">
                    @csrf
                    <input type="hidden" name="metode_pembayaran_id" id="metodePembayaranId" value="{{ $defaultMetode?->id }}">

                    <label class="small fw-semibold mb-2">Metode Pembayaran</label>
                    <div class="pay-method-grid mb-3">
                        @foreach($metodeList as $m)
                            <div class="pay-method-card {{ $defaultMetode && $defaultMetode->id === $m->id ? 'active' : '' }}"
                                 data-id="{{ $m->id }}" data-kode="{{ $m->kode }}">
                                <i class="bi {{ $m->icon }}"></i>
                                <span class="small">{{ $m->nama_metode }}</span>
                            </div>
                        @endforeach
                    </div>

                    <label class="small fw-semibold mb-1">Nominal Pembayaran</label>
                    <div class="input-group mb-2">
                        <span class="input-group-text bg-white fw-semibold text-muted">Rp</span>
                        <input type="number" step="1" min="0" name="nominal_bayar" id="nominalBayarInput"
                               value="{{ (int) $quickNominal }}"
                               class="form-control fw-bold text-end fs-5" required>
                    </div>

                    @if($sisa > 0)
                    <div class="d-flex gap-1 mb-3">
                        <button type="button" class="quick-amt-btn" data-amt="{{ (int) $sisa }}">Uang pas</button>
                        <button type="button" class="quick-amt-btn" data-amt="50000">50rb</button>
                        <button type="button" class="quick-amt-btn" data-amt="100000">100rb</button>
                        <button type="button" class="quick-amt-btn" data-amt="{{ (int) (ceil($sisa / 50000) * 50000) }}">Bulat</button>
                    </div>
                    @endif

                    <div id="refNonTunaiGroup" class="mb-3" style="display:none;">
                        <label class="small fw-semibold mb-1">No. Referensi QRIS / Kartu</label>
                        <input type="text" name="referensi_non_tunai" class="form-control form-control-sm" placeholder="Contoh: QRIS-123456">
                    </div>

                    <div class="pay-summary-box mb-3 small">
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Subtotal</span>
                            <span>Rp {{ number_format($activeTransaksi->subtotal_biaya, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Diskon DSM</span>
                            <span class="text-success">- Rp {{ number_format($activeTransaksi->nominal_diskon, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1 fw-semibold">
                            <span>Total Tagihan</span>
                            <span>Rp {{ number_format($total, 0, ',', '.') }}</span>
                        </div>
                        @if($activeTransaksi->total_dibayar > 0)
                        <div class="d-flex justify-content-between mb-1">
                            <span class="text-muted">Sudah Dibayar</span>
                            <span>Rp {{ number_format($activeTransaksi->total_dibayar, 0, ',', '.') }}</span>
                        </div>
                        <div class="d-flex justify-content-between mb-1 fw-semibold text-warning">
                            <span>Sisa Tunggakan</span>
                            <span>Rp {{ number_format($sisa, 0, ',', '.') }}</span>
                        </div>
                        @endif
                        <hr class="my-2" style="border-style:dashed;border-color:#c6d3ce;">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="fw-bold" id="calcKembalianLabel">Kembalian</span>
                            <span class="fw-bold text-success fs-5" id="calcKembalian">Rp 0</span>
                        </div>
                    </div>

                    <button type="submit" class="btn btn-dsm w-100 py-2">
                        <i class="bi bi-check2-circle me-1"></i>
                        {{ $isGratisDsm ? 'Konfirmasi Klaim Gratis DSM' : 'Konfirmasi Pembayaran' }}
                    </button>
                    <div class="text-center text-muted mt-2" style="font-size:11px">
                        Pastikan nominal &amp; metode sudah sesuai. Pengambilan obat dilakukan setelah lunas.
                    </div>
                </form>
            @endif
        @else
            <div class="text-center text-muted py-5 small">Panel pembayaran aktif setelah transaksi dipilih.</div>
        @endif
    </div>
</div>

<!-- MODAL: TAGIHAN BARU -->
<div class="modal fade" id="modalTrxBaru" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('transaksi.store') }}" method="POST" class="modal-content border-0 rounded-4 shadow">
            @csrf
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Buat Tagihan Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Pilih Pasien</label>
                    <select name="pasien_id" class="form-select" required>
                        <option value="">-- Pilih pasien --</option>
                        @foreach($pasienList as $ps)
                            <option value="{{ $ps->id }}">
                                {{ $ps->nama_pasien }} ({{ $ps->no_rm }}) — {{ $ps->status_warga_label }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Diskon (opsional — otomatis jika Warga UNISA)</label>
                    <select name="diskon_id" class="form-select">
                        <option value="">Otomatis sesuai status warga pasien</option>
                        @foreach($diskonList as $dk)
                            <option value="{{ $dk->id }}">{{ $dk->nama_diskon }} ({{ $dk->label_nilai }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-semibold">Catatan</label>
                    <textarea name="catatan" class="form-control" rows="2" placeholder="Opsional"></textarea>
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-dsm-outline btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-dsm btn-sm px-3">Buat Tagihan</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL: TAMBAH ITEM -->
@if($activeTransaksi)
<div class="modal fade" id="modalTambahItem" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('transaksi.item.store', $activeTransaksi) }}" method="POST" class="modal-content border-0 rounded-4 shadow">
            @csrf
            <div class="modal-header border-bottom">
                <h5 class="modal-title fw-bold">Tambah Item Tagihan</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Layanan / Tindakan / Obat / SKS</label>
                    <select name="layanan_id" id="layananSelect" class="form-select" required>
                        @foreach($layananList as $ly)
                            <option value="{{ $ly->id }}" data-harga="{{ (float) $ly->tarif_layanan }}">
                                [{{ strtoupper($ly->jenis_item) }}] {{ $ly->nama_layanan }} — Rp {{ number_format($ly->tarif_layanan, 0, ',', '.') }}
                                @if($ly->jenis_item === 'obat' && $ly->stok !== null) (Stok: {{ $ly->stok }}) @endif
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold">Jumlah</label>
                    <input type="number" name="jumlah" id="itemQty" value="1" min="1" max="100" class="form-control" required>
                </div>
                <div class="pos-info-box d-flex justify-content-between align-items-center">
                    <span class="small text-muted">Estimasi Subtotal</span>
                    <span class="fw-bold text-success" id="previewSubtotal">Rp 0</span>
                </div>
            </div>
            <div class="modal-footer border-top">
                <button type="button" class="btn btn-dsm-outline btn-sm" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-dsm btn-sm px-3">Tambahkan Item</button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection
