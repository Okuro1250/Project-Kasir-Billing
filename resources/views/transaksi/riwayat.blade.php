@extends('layouts.app')

@section('title', 'Riwayat Transaksi')
@section('page-title', 'Riwayat Transaksi')

@section('content')
    <section class="content-card">
        <p>Total tunggakan pada hasil: Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</p>
        <form method="GET" class="form-grid">
            <label class="field">Cari<input name="q" value="{{ $q }}" placeholder="Kode transaksi atau pasien"></label>
            <label class="field">Status
                <select name="status">
                    <option value="">Semua</option>
                    @foreach (['belum_dibayar' => 'Belum dibayar', 'dibayar_sebagian' => 'Dibayar sebagian', 'lunas' => 'Lunas'] as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <label class="field">Dari<input type="date" name="dari" value="{{ $dari }}"></label>
            <label class="field">Sampai<input type="date" name="sampai" value="{{ $sampai }}"></label>
            <button class="button" type="submit">Filter</button>
        </form>
        <p>
    <a class="button" href="{{ route('transaksi.index') }}">+ Tambah Transaksi</a>

    <a class="button button-secondary" href="{{ route('laporan.index') }}">Laporan</a></p>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Kode</th><th>Tanggal</th><th>Pasien</th><th>Kasir</th><th>Status</th><th>Total</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($transaksi as $trx)
                        <tr>
                            <td>{{ $trx->kode_transaksi }}</td><td>{{ $trx->tanggal_transaksi?->format('d-m-Y H:i') }}</td>
                            <td>{{ $trx->pasien?->nama_pasien ?? '-' }}</td><td>{{ $trx->kasir?->name ?? '-' }}</td>
                            <td>{{ $trx->status_label }}</td><td>Rp {{ number_format((float) $trx->total_biaya, 0, ',', '.') }}</td>
                            <td>
                                <a href="{{ route('transaksi.show', $trx) }}">Detail</a> |
                                <a href="{{ route('transaksi.struk', $trx) }}">Struk</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7">Belum ada riwayat transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $transaksi->links() }}
    </section>
@endsection
