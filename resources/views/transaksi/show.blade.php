@extends('layouts.app')
@section('title', 'Detail Transaksi')
@section('page-title', 'Detail Transaksi ' . $transaksi->kode_transaksi)
@section('page-subtitle', 'Rincian layanan, diskon DSM, pembayaran, dan bukti transaksi')

@section('topbar-actions')
    <a href="{{ route('transaksi.struk', $transaksi) }}" target="_blank" class="btn btn-dsm btn-sm">
        <i class="bi bi-printer me-1"></i> Cetak Struk
    </a>
    @if($transaksi->suratKeteranganSehat)
        <a href="{{ route('sks.cetak', $transaksi->suratKeteranganSehat) }}" target="_blank" class="btn btn-dsm-outline btn-sm">
            <i class="bi bi-file-earmark-check me-1"></i> Cetak SKS
        </a>
    @endif
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-8">
        <div class="dsm-card p-4 mb-3">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="text-muted small">Pasien</div>
                    <h2 class="h5 fw-bold mb-1">{{ $transaksi->pasien?->nama_pasien }}</h2>
                    <div class="small text-muted">{{ $transaksi->pasien?->no_rm }} &bull; {{ $transaksi->pasien?->nim_ktm ?: 'Non-KTM' }} &bull; {{ $transaksi->pasien?->status_warga_label }}</div>
                </div>
                <span class="dsm-badge {{ $transaksi->status_badge_class }} fs-6">{{ $transaksi->status_label }}</span>
            </div>

            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Item</th>
                            <th>Kategori</th>
                            <th class="text-center">Qty</th>
                            <th class="text-end">Harga</th>
                            <th class="text-end">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($transaksi->detailTransaksi as $d)
                        <tr>
                            <td>
                                <div class="fw-medium">{{ $d->nama_item }}</div>
                                @if(! $d->kena_diskon)<span class="dsm-badge badge-sks">Tidak kena diskon DSM</span>@endif
                            </td>
                            <td>{{ $d->jenis_label }}</td>
                            <td class="text-center">{{ $d->jumlah }}</td>
                            <td class="text-end">Rp {{ number_format($d->harga_satuan, 0, ',', '.') }}</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($d->subtotal, 0, ',', '.') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div class="dsm-card p-4">
            <div class="fw-bold mb-3">Riwayat Pembayaran</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead>
                        <tr>
                            <th>Kode &amp; Waktu</th>
                            <th>Metode</th>
                            <th class="text-end">Diterima</th>
                            <th class="text-end">Masuk Tagihan</th>
                            <th class="text-end">Kembalian</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($transaksi->pembayaran as $p)
                        <tr>
                            <td>
                                <div class="fw-semibold small">{{ $p->kode_pembayaran }}</div>
                                <div class="text-muted small">{{ $p->tanggal_pembayaran->format('d/m/Y H:i') }}</div>
                            </td>
                            <td>{{ $p->metodePembayaran?->nama_metode }} @if($p->referensi_non_tunai)<div class="text-muted small">{{ $p->referensi_non_tunai }}</div>@endif</td>
                            <td class="text-end">Rp {{ number_format($p->nominal_bayar, 0, ',', '.') }}</td>
                            <td class="text-end fw-semibold">Rp {{ number_format($p->nominal_diterapkan, 0, ',', '.') }}</td>
                            <td class="text-end">Rp {{ number_format($p->kembalian, 0, ',', '.') }}</td>
                            <td>
                                <span class="dsm-badge {{ $p->status_pembayaran === 'berhasil' ? 'status-lunas' : 'status-menunggu' }}">
                                    {{ ucfirst($p->status_pembayaran) }}
                                </span>
                            </td>
                            <td class="text-end">
                                @if($p->status_pembayaran === 'berhasil' && auth()->user()->isAdmin())
                                <form action="{{ route('pembayaran.batal', $p) }}" method="POST" onsubmit="return confirm('Batalkan pembayaran ini?')">
                                    @csrf @method('PATCH')
                                    <button type="submit" class="btn btn-sm btn-outline-danger py-0 px-2">Batal</button>
                                </form>
                                @endif
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="7" class="text-center text-muted py-3">Belum ada pembayaran tercatat.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="col-lg-4">
        <div class="dsm-card p-4">
            <div class="fw-bold mb-3">Ringkasan Tagihan</div>
            <div class="d-flex justify-content-between mb-2 small"><span class="text-muted">Kasir</span><span class="fw-medium">{{ $transaksi->kasir?->name ?? '-' }}</span></div>
            <div class="d-flex justify-content-between mb-2 small"><span class="text-muted">Tanggal</span><span>{{ $transaksi->tanggal_transaksi->translatedFormat('d M Y, H:i') }}</span></div>
            <div class="d-flex justify-content-between mb-2 small"><span class="text-muted">Diskon</span><span>{{ $transaksi->diskon?->nama_diskon ?? 'Tidak ada' }}</span></div>
            <hr>
            <div class="d-flex justify-content-between mb-1 small"><span class="text-muted">Subtotal</span><span>Rp {{ number_format($transaksi->subtotal_biaya, 0, ',', '.') }}</span></div>
            <div class="d-flex justify-content-between mb-2 small"><span class="text-muted">Potongan Diskon</span><span class="text-success">- Rp {{ number_format($transaksi->nominal_diskon, 0, ',', '.') }}</span></div>
            <div class="d-flex justify-content-between mb-2 fw-bold"><span>Total Tagihan</span><span>Rp {{ number_format($transaksi->total_biaya, 0, ',', '.') }}</span></div>
            <div class="d-flex justify-content-between mb-2 small"><span class="text-muted">Sudah Dibayar</span><span class="text-success">Rp {{ number_format($transaksi->total_dibayar, 0, ',', '.') }}</span></div>
            <div class="d-flex justify-content-between fw-bold {{ $transaksi->sisa_tunggakan > 0 ? 'text-danger' : 'text-success' }}">
                <span>Sisa Tunggakan</span><span>Rp {{ number_format($transaksi->sisa_tunggakan, 0, ',', '.') }}</span>
            </div>
            @if($transaksi->status_pembayaran !== 'lunas' && in_array(auth()->user()->role, ['admin', 'kasir']))
                <a href="{{ route('transaksi.index', ['selected' => $transaksi->id]) }}" class="btn btn-dsm w-100 mt-3">Lanjutkan Pembayaran</a>
            @endif
        </div>
    </div>
</div>
@endsection
