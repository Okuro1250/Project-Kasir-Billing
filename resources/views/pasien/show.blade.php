@extends('layouts.app')
@section('title', 'Detail Pasien')
@section('page-title', 'Detail Pasien')

@section('content')
    <section class="content-card">
        <h2>{{ $pasien->nama_pasien }} — {{ $pasien->no_rm }}</h2>
        <p>Status warga: {{ $pasien->status_warga_label }} | Poli: {{ $pasien->poli_tujuan }}</p>
        <p>Telepon: {{ $pasien->no_telepon ?? '-' }} | Alamat: {{ $pasien->alamat ?? '-' }}</p>
        <p>Total tunggakan: Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</p>
        <p>
            <a class="button" href="{{ route('rekam-medis.create', ['pasien_id' => $pasien->id]) }}">Buat kunjungan RME</a>
            <a class="button button-secondary" href="{{ route('pasien.edit', $pasien) }}">Edit pasien</a>
        </p>
        <h3>Rekam medis</h3>
        @forelse ($pasien->rekamMedis as $kunjungan)
            <p><a href="{{ route('rekam-medis.show', $kunjungan) }}">{{ $kunjungan->no_kunjungan }}</a> — {{ $kunjungan->tanggal_periksa->format('d-m-Y H:i') }} — {{ $kunjungan->poli_tujuan }}</p>
        @empty
            <p>Belum ada kunjungan.</p>
        @endforelse
        <h3>Transaksi</h3>
        @forelse ($pasien->transaksi as $transaksi)
            <p><a href="{{ route('transaksi.show', $transaksi) }}">{{ $transaksi->kode_transaksi }}</a> — {{ $transaksi->status_label }} — Rp {{ number_format((float) $transaksi->total_biaya, 0, ',', '.') }}</p>
        @empty
            <p>Belum ada transaksi.</p>
        @endforelse
    </section>
@endsection
