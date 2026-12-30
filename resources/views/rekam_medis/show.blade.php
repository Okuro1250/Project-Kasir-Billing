@extends('layouts.app')
@section('title', 'Detail Rekam Medis')
@section('page-title', 'Detail Rekam Medis')

@section('content')
    <section class="content-card">
        <h2>{{ $rm->no_kunjungan }}</h2>
        <p>Pasien: <a href="{{ route('pasien.show', $rm->pasien) }}">{{ $rm->pasien->nama_pasien }}</a> ({{ $rm->pasien->no_rm }})</p>
        <p>Tanggal: {{ $rm->tanggal_periksa->format('d-m-Y H:i') }} | Poli: {{ $rm->poli_tujuan }}</p>
        <p>Keluhan: {{ $rm->keluhan ?? '-' }}</p>
        <p>Hasil pemeriksaan: {{ $rm->hasil_pemeriksaan }}</p>
        <p>Catatan: {{ $rm->catatan_pelayanan ?? '-' }}</p>
        @if ($rm->transaksi)
            <p>Tagihan: <a href="{{ route('transaksi.show', $rm->transaksi) }}">{{ $rm->transaksi->kode_transaksi }}</a></p>
        @endif
        @if ($rm->suratKeteranganSehat)
            <p><a class="button button-secondary" href="{{ route('sks.cetak', $rm->suratKeteranganSehat) }}">Cetak SKS</a></p>
        @endif
        <a class="button" href="{{ route('antrian.resep') }}">Antrean resep</a>
    </section>
@endsection
