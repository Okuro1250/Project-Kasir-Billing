@extends('layouts.app')

@section('title', 'Detail Pasien - Kasir Billing')

@section('page-title', 'Detail Pasien')

@section('content')
    <div class="page-stack">
        <div class="page-heading">
            <div><h2>{{ $pasien->nama_pasien }}</h2><p>{{ $pasien->no_rm }} · {{ $pasien->status_warga_label }}</p></div>
            <div class="inline-actions">
                <a class="button button-secondary" href="{{ route('pasien.index') }}">Kembali</a>
                <a class="button button-primary" href="{{ route('pasien.edit', $pasien) }}">Ubah data</a>
                @if (in_array(auth()->user()->role, ['admin', 'petugas_klinik'], true))
                    <a class="button button-secondary" href="{{ route('rekam-medis.create', ['pasien_id' => $pasien->id]) }}">Catat RME</a>
                @endif
            </div>
        </div>

        <section class="panel">
            <div class="record-grid">
                <div class="record-card"><span>NIM / KTM</span><strong>{{ $pasien->nim_ktm ?: '-' }}</strong></div>
                <div class="record-card"><span>Jenis kelamin</span><strong>{{ $pasien->jenis_kelamin }}</strong></div>
                <div class="record-card"><span>Tanggal lahir</span><strong>{{ $pasien->tanggal_lahir?->format('d/m/Y') ?? '-' }}</strong></div>
                <div class="record-card"><span>Nomor telepon</span><strong>{{ $pasien->no_telepon ?: '-' }}</strong></div>
                <div class="record-card"><span>Poli tujuan</span><strong>{{ $pasien->poli_tujuan }}</strong></div>
                <div class="record-card"><span>Alamat</span><strong>{{ $pasien->alamat ?: '-' }}</strong></div>
            </div>
        </section>

        <div class="summary-grid">
            <div class="summary-card is-total"><span>Total tunggakan</span><strong>Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</strong></div>
            <div class="summary-card"><span>Kunjungan</span><strong>{{ $pasien->rekamMedis->count() }}</strong></div>
            <div class="summary-card"><span>Tagihan</span><strong>{{ $pasien->transaksi->count() }}</strong></div>
            <div class="summary-card"><span>Surat sehat</span><strong>{{ $pasien->suratKeteranganSehat->count() }}</strong></div>
        </div>

        <section class="panel">
            <div class="panel-heading"><h2>Riwayat kunjungan</h2></div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>No. Kunjungan</th><th>Tanggal</th><th>Poli</th><th>Keluhan</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($pasien->rekamMedis as $rme)
                            <tr>
                                <td>{{ $rme->no_kunjungan }}</td>
                                <td>{{ $rme->tanggal_periksa?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td>{{ $rme->poli_tujuan }}</td>
                                <td>{{ \Illuminate\Support\Str::limit($rme->keluhan ?: '-', 70) }}</td>
                                <td><a href="{{ route('rekam-medis.show', $rme) }}">Lihat RME</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty-state">Belum ada kunjungan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="panel">
            <div class="panel-heading"><h2>Riwayat tagihan</h2></div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Kode transaksi</th><th>Tanggal</th><th>Total</th><th>Sudah dibayar</th><th>Sisa</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($pasien->transaksi as $transaksi)
                            <tr>
                                <td>{{ $transaksi->kode_transaksi }}</td>
                                <td>{{ $transaksi->tanggal_transaksi?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td>Rp {{ number_format((float) $transaksi->total_akhir, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format((float) $transaksi->total_dibayar, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format((float) $transaksi->sisa_tunggakan, 0, ',', '.') }}</td>
                                <td><span class="status-badge {{ $transaksi->status_badge_class }}">{{ $transaksi->status_label }}</span></td>
                                <td><a href="{{ route('transaksi.show', $transaksi) }}">Detail</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="empty-state">Belum ada tagihan pasien.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
