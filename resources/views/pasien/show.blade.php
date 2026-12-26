@extends('layouts.app')
@section('title', $pasien->nama_pasien)
@section('page-title', $pasien->nama_pasien)
@section('page-subtitle', $pasien->no_rm . ' • ' . $pasien->status_warga_label)

@section('topbar-actions')
    @if(in_array(auth()->user()->role, ['admin', 'petugas_klinik']))
        <a href="{{ route('rekam-medis.create', ['pasien_id' => $pasien->id]) }}" class="btn btn-dsm btn-sm">+ Input RME</a>
    @endif
    <a href="{{ route('pasien.edit', $pasien) }}" class="btn btn-dsm-outline btn-sm">Edit Data</a>
@endsection

@section('content')
<div class="row g-3">
    <div class="col-lg-4">
        <div class="dsm-card p-4">
            <div class="d-flex align-items-center gap-3 mb-3">
                <div class="dsm-avatar-sm dsm-avatar-green" style="width:48px;height:48px;font-size:16px">{{ $pasien->inisial }}</div>
                <div>
                    <div class="fw-bold">{{ $pasien->nama_pasien }}</div>
                    <span class="dsm-badge {{ $pasien->isWargaUnisa() ? 'badge-dsm' : 'status-menunggu' }}">{{ $pasien->status_warga_label }}</span>
                </div>
            </div>
            <div class="small d-flex flex-column gap-2">
                <div class="d-flex justify-content-between"><span class="text-muted">No. RM</span><strong>{{ $pasien->no_rm }}</strong></div>
                <div class="d-flex justify-content-between"><span class="text-muted">NIM / KTM</span><span>{{ $pasien->nim_ktm ?: '-' }}</span></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Jenis Kelamin</span><span>{{ $pasien->jenis_kelamin }}</span></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Tanggal Lahir</span><span>{{ $pasien->tanggal_lahir?->translatedFormat('d M Y') ?? '-' }}</span></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Telepon</span><span>{{ $pasien->no_telepon ?: '-' }}</span></div>
                <div class="d-flex justify-content-between"><span class="text-muted">Poli Default</span><span>{{ $pasien->poli_tujuan }}</span></div>
                <div class="pt-2 border-top"><span class="text-muted d-block mb-1">Alamat</span>{{ $pasien->alamat ?: '-' }}</div>
                <div class="pt-2 border-top d-flex justify-content-between">
                    <span class="text-muted">Total Tunggakan</span>
                    <strong class="{{ $totalTunggakan > 0 ? 'text-danger' : 'text-success' }}">Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</strong>
                </div>
            </div>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="dsm-card overflow-hidden mb-3">
            <div class="p-3 border-bottom fw-bold">Riwayat Transaksi &amp; Tagihan</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Kode</th><th>Tanggal</th><th class="text-end">Total</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @forelse($pasien->transaksi as $trx)
                        <tr>
                            <td class="fw-semibold small">{{ $trx->kode_transaksi }}</td>
                            <td class="small">{{ $trx->tanggal_transaksi->format('d/m/Y H:i') }}</td>
                            <td class="text-end">Rp {{ number_format($trx->total_biaya, 0, ',', '.') }}</td>
                            <td><span class="dsm-badge {{ $trx->status_badge_class }}">{{ $trx->status_label }}</span></td>
                            <td class="text-end"><a href="{{ route('transaksi.show', $trx) }}" class="btn btn-dsm-outline btn-sm">Detail</a></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-3 small">Belum ada transaksi.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <div class="dsm-card overflow-hidden">
            <div class="p-3 border-bottom fw-bold">Riwayat Surat Keterangan Sehat (SKS)</div>
            <div class="table-responsive">
                <table class="table mb-0">
                    <thead><tr><th>Nomor Surat</th><th>Tanggal</th><th>Hasil</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @forelse($pasien->suratKeteranganSehat as $sks)
                        <tr>
                            <td class="small fw-semibold">{{ $sks->nomor_surat }}</td>
                            <td class="small">{{ $sks->tanggal_terbit->format('d/m/Y') }}</td>
                            <td class="small">{{ $sks->hasil_pemeriksaan }}</td>
                            <td><span class="dsm-badge {{ $sks->status_validasi === 'tervalidasi' ? 'status-lunas' : 'status-sebagian' }}">{{ ucfirst($sks->status_validasi) }}</span></td>
                            <td class="text-end"><a href="{{ route('sks.cetak', $sks) }}" target="_blank" class="btn btn-dsm-outline btn-sm">Cetak</a></td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-center text-muted py-3 small">Belum ada SKS.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
