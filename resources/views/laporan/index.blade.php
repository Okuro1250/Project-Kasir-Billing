@extends('layouts.app')

@section('title', 'Laporan Klinik')
@section('page-title', 'Laporan Keuangan dan Transaksi')

@section('content')
    <section class="content-card">
        <form method="GET" class="form-grid">
            <label class="field">Periode
                <select name="periode">
                    @foreach (['harian' => 'Harian', 'mingguan' => 'Mingguan', 'bulanan' => 'Bulanan', 'triwulan' => 'Tiga bulan', 'custom' => 'Rentang tanggal'] as $value => $label)
                        <option value="{{ $value }}" @selected($periode === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="field">Dari<input type="date" name="dari" value="{{ $dari }}"></label>
            <label class="field">Sampai<input type="date" name="sampai" value="{{ $sampai }}"></label>
            <label class="field">Status
                <select name="status">
                    <option value="">Semua</option>
                    @foreach (['belum_dibayar' => 'Belum dibayar', 'dibayar_sebagian' => 'Dibayar sebagian', 'lunas' => 'Lunas'] as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="field">Metode pembayaran
                <select name="metode_id">
                    <option value="">Semua</option>
                    @foreach ($metodeList as $metode)
                        <option value="{{ $metode->id }}" @selected($metodeId == $metode->id)>{{ $metode->nama_metode }}</option>
                    @endforeach
                </select>
            </label>
            <label class="field">Jenis layanan
                <select name="jenis_layanan">
                    <option value="">Semua</option>
                    @foreach (['konsultasi', 'tindakan', 'obat', 'sks'] as $jenis)
                        <option value="{{ $jenis }}" @selected($jenisLayanan === $jenis)>{{ ucfirst($jenis) }}</option>
                    @endforeach
                </select>
            </label>
            <button class="button" type="submit">Tampilkan</button>
        </form>
        <p>
            <a class="button button-secondary" href="{{ route('laporan.cetak', request()->query()) }}">Cetak / Simpan PDF</a>
            <a class="button button-secondary" href="{{ route('laporan.export', request()->query()) }}">Ekspor CSV</a>
        </p>
    </section>

    <section class="metric-grid">
        <div class="metric">Pemasukan terverifikasi<strong>Rp {{ number_format($totalPemasukan, 0, ',', '.') }}</strong></div>
        <div class="metric">Total tagihan<strong>Rp {{ number_format($totalTagihan, 0, ',', '.') }}</strong></div>
        <div class="metric">Diskon<strong>Rp {{ number_format($totalDiskon, 0, ',', '.') }}</strong></div>
        <div class="metric">Tunggakan<strong>Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</strong></div>
    </section>

    <section class="content-card">
        <h2>Rincian transaksi ({{ $dari }} s.d. {{ $sampai }})</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Kode</th><th>Tanggal</th><th>Pasien</th><th>Tagihan</th><th>Dibayar</th><th>Sisa</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($transaksi as $trx)
                        <tr>
                            <td><a href="{{ route('transaksi.show', $trx) }}">{{ $trx->kode_transaksi }}</a></td>
                            <td>{{ $trx->tanggal_transaksi->format('d-m-Y H:i') }}</td>
                            <td>{{ $trx->pasien?->nama_pasien ?? '-' }}</td>
                            <td>Rp {{ number_format((float) $trx->total_biaya, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format((float) $trx->total_dibayar, 0, ',', '.') }}</td>
                            <td>Rp {{ number_format((float) $trx->sisa_tunggakan, 0, ',', '.') }}</td>
                            <td>{{ $trx->status_label }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7">Tidak ada transaksi pada rentang ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <h3>Rekap metode pembayaran</h3>
        @forelse ($rekapMetode as $namaMetode => $rekap)
            <p>{{ $namaMetode }}: {{ $rekap['jumlah'] }} pembayaran — Rp {{ number_format($rekap['total'], 0, ',', '.') }}</p>
        @empty
            <p>Belum ada pembayaran pada periode ini.</p>
        @endforelse
        <h3>Rekap jenis layanan</h3>
        @forelse ($rekapJenis as $jenis => $rekap)
            <p>{{ $jenis }}: {{ $rekap['qty'] }} item — Rp {{ number_format($rekap['subtotal'], 0, ',', '.') }}</p>
        @empty
            <p>Belum ada rincian layanan.</p>
        @endforelse
    </section>

    <section class="content-card">
        <h2>Pergerakan stok obat</h2>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Tanggal</th><th>Obat</th><th>Jenis</th><th>Jumlah</th><th>Stok sebelum → sesudah</th><th>Keterangan</th></tr></thead>
                <tbody>
                    @forelse ($obatLogs as $log)
                        <tr><td>{{ $log->tanggal->format('d-m-Y H:i') }}</td><td>{{ $log->layanan->nama_layanan }}</td><td>{{ $log->tipe }}</td><td>{{ $log->jumlah }}</td><td>{{ $log->stok_sebelum }} → {{ $log->stok_sesudah }}</td><td>{{ $log->keterangan }}</td></tr>
                    @empty
                        <tr><td colspan="6">Belum ada pergerakan stok pada periode ini.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
