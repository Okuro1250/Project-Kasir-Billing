@extends('layouts.print')
@section('title', 'Struk ' . $transaksi->kode_transaksi)

@section('content')
<div class="print-paper thermal">
    <div class="text-center border-bottom pb-2 mb-2" style="border-style:dashed !important;">
        <div class="fw-bold fs-6">KLINIK DSM UNISA YOGYAKARTA</div>
        <div class="small">Jl. Siliwangi (Ringroad Barat) No. 63, Nogotirto</div>
        <div class="small">Sleman, D.I. Yogyakarta</div>
        <div class="small fw-semibold mt-1">BUKTI PEMBAYARAN / STRUK RESMI</div>
    </div>

    <div class="small mb-2">
        <div>No. TRX : <strong>{{ $transaksi->kode_transaksi }}</strong></div>
        <div>Tanggal : {{ $transaksi->tanggal_transaksi->format('d/m/Y H:i') }}</div>
        <div>Pasien  : {{ $transaksi->pasien?->nama_pasien }}</div>
        <div>No. RM  : {{ $transaksi->pasien?->no_rm }}</div>
        <div>Status  : {{ $transaksi->pasien?->status_warga_label }}</div>
        <div>Kasir   : {{ $transaksi->kasir?->name ?? '-' }}</div>
    </div>

    <div class="border-top border-bottom py-2 mb-2 small" style="border-style:dashed !important;">
        @foreach($transaksi->detailTransaksi as $d)
            <div class="d-flex justify-content-between">
                <span>{{ $d->nama_item }} @if(! $d->kena_diskon)*@endif</span>
            </div>
            <div class="d-flex justify-content-between text-muted mb-1">
                <span>&nbsp; {{ $d->jumlah }} x {{ number_format($d->harga_satuan, 0, ',', '.') }}</span>
                <span class="text-dark">{{ number_format($d->subtotal, 0, ',', '.') }}</span>
            </div>
        @endforeach
    </div>

    <div class="small mb-2">
        <div class="d-flex justify-content-between"><span>Subtotal</span><span>Rp {{ number_format($transaksi->subtotal_biaya, 0, ',', '.') }}</span></div>
        <div class="d-flex justify-content-between"><span>Diskon DSM</span><span>- Rp {{ number_format($transaksi->nominal_diskon, 0, ',', '.') }}</span></div>
        <div class="d-flex justify-content-between fw-bold fs-6 mt-1"><span>TOTAL</span><span>Rp {{ number_format($transaksi->total_biaya, 0, ',', '.') }}</span></div>
        <div class="d-flex justify-content-between"><span>Dibayar</span><span>Rp {{ number_format($transaksi->total_dibayar, 0, ',', '.') }}</span></div>
        @if($transaksi->sisa_tunggakan > 0)
            <div class="d-flex justify-content-between fw-bold"><span>SISA</span><span>Rp {{ number_format($transaksi->sisa_tunggakan, 0, ',', '.') }}</span></div>
        @endif
        @php
            $lastPay = $transaksi->pembayaran->last();
        @endphp
        @if($lastPay)
            <div class="d-flex justify-content-between mt-1"><span>Metode</span><span>{{ $lastPay->metodePembayaran?->nama_metode }}</span></div>
            <div class="d-flex justify-content-between"><span>Kembalian</span><span>Rp {{ number_format($lastPay->kembalian, 0, ',', '.') }}</span></div>
        @endif
    </div>

    <div class="text-center border-top pt-2 small" style="border-style:dashed !important;">
        <div class="fw-bold">STATUS: {{ strtoupper($transaksi->status_label) }}</div>
        @if($transaksi->hasSksItem())
            <div class="mt-1">(*) Item SKS tidak ditanggung diskon DSM.</div>
        @endif
        <div class="mt-2">Pengambilan obat dilakukan setelah pembayaran lunas.</div>
        <div class="mt-1">Terima kasih &amp; semoga lekas sembuh.</div>
    </div>
</div>
@endsection
