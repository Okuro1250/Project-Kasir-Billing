@extends('layouts.print')
@section('title', 'SKS ' . $sks->nomor_surat)

@push('styles')
<style>
    .sks-paper { font-family: 'Times New Roman', serif; line-height: 1.6; }
    .sks-kop { border-bottom: 3px double #111; padding-bottom: 10px; margin-bottom: 24px; }
</style>
@endpush

@section('content')
<div class="print-paper sks-paper">
    <div class="text-center sks-kop">
        <div class="fw-bold fs-5 text-uppercase">Klinik DSM Universitas 'Aisyiyah Yogyakarta</div>
        <div class="small">Jl. Siliwangi (Ringroad Barat) No. 63, Nogotirto, Gamping, Sleman, D.I. Yogyakarta 55592</div>
        <div class="small">Layanan Kesehatan Mahasiswa, Sivitas Akademika &amp; Administrasi Klinik</div>
    </div>

    <div class="text-center mb-4">
        <div class="fw-bold fs-5 text-decoration-underline text-uppercase">Surat Keterangan Sehat</div>
        <div class="small">Nomor: {{ $sks->nomor_surat }}</div>
    </div>

    <p>Yang bertanda tangan di bawah ini, Dokter Pemeriksa pada Klinik DSM Universitas 'Aisyiyah Yogyakarta, menerangkan dengan sesungguhnya bahwa:</p>

    <table class="table table-borderless table-sm mb-3" style="width:90%;margin-left:18px;">
        <tr><td style="width:32%">Nama Lengkap</td><td style="width:3%">:</td><td><strong>{{ $sks->pasien?->nama_pasien }}</strong></td></tr>
        <tr><td>No. RM / NIM</td><td>:</td><td>{{ $sks->pasien?->no_rm }} / {{ $sks->pasien?->nim_ktm ?: '-' }}</td></tr>
        <tr><td>Jenis Kelamin</td><td>:</td><td>{{ $sks->pasien?->jenis_kelamin }}</td></tr>
        <tr><td>Tanggal Lahir</td><td>:</td><td>{{ $sks->pasien?->tanggal_lahir?->translatedFormat('d F Y') ?? '-' }}</td></tr>
        <tr><td>Alamat</td><td>:</td><td>{{ $sks->pasien?->alamat ?: '-' }}</td></tr>
    </table>

    <p>Telah dilakukan pemeriksaan kesehatan fisik pada tanggal <strong>{{ $sks->tanggal_terbit->translatedFormat('d F Y') }}</strong> dengan hasil sebagai berikut:</p>

    <table class="table table-borderless table-sm mb-3" style="width:90%;margin-left:18px;">
        <tr><td style="width:32%">Berat Badan</td><td style="width:3%">:</td><td>{{ $sks->berat_badan ?: '-' }}</td></tr>
        <tr><td>Tinggi Badan</td><td>:</td><td>{{ $sks->tinggi_badan ?: '-' }}</td></tr>
        <tr><td>Tekanan Darah</td><td>:</td><td>{{ $sks->tekanan_darah ?: '-' }}</td></tr>
        <tr><td>Golongan Darah</td><td>:</td><td>{{ $sks->golongan_darah ?: '-' }}</td></tr>
        <tr><td>Keterangan Medis</td><td>:</td><td><strong>{{ $sks->hasil_pemeriksaan }}</strong></td></tr>
    </table>

    <p>Surat keterangan sehat ini diterbitkan untuk keperluan: <strong>{{ $sks->keperluan }}</strong>.@if($sks->keterangan) {{ $sks->keterangan }}@endif</p>
    <p>Demikian surat keterangan ini dibuat untuk dapat dipergunakan sebagaimana mestinya.</p>

    <div class="d-flex justify-content-end mt-5">
        <div class="text-center" style="width:240px;">
            <div>Yogyakarta, {{ $sks->tanggal_terbit->translatedFormat('d F Y') }}</div>
            <div>Dokter Pemeriksa,</div>
            <div style="height:64px;"></div>
            <div class="fw-bold text-decoration-underline">{{ $sks->validator?->name ?? 'dr. Melisa' }}</div>
            <div class="small">Klinik DSM UNISA Yogyakarta</div>
        </div>
    </div>
</div>
@endsection
