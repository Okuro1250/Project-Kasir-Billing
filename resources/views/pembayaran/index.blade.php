@extends('layouts.app')

@section('title', 'Bukti Pembayaran')
@section('page-title', 'Bukti Pembayaran')

@section('content')
    <section class="content-card">
        <form method="GET" class="form-grid">
            <label class="field">Cari pembayaran, transaksi, atau pasien
                <input name="q" value="{{ $q }}">
            </label>
            <button class="button" type="submit">Cari</button>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Kode pembayaran</th><th>Tanggal</th><th>Pasien</th><th>Transaksi</th><th>Metode</th><th>Nominal</th><th>Status</th></tr></thead>
                <tbody>
                    @forelse ($pembayaran as $item)
                        <tr>
                            <td>{{ $item->kode_pembayaran }}</td>
                            <td>{{ $item->tanggal_pembayaran?->format('d-m-Y H:i') }}</td>
                            <td>{{ $item->transaksi?->pasien?->nama_pasien ?? '-' }}</td>
                            <td><a href="{{ route('transaksi.show', $item->transaksi) }}">{{ $item->transaksi?->kode_transaksi ?? '-' }}</a></td>
                            <td>{{ $item->metodePembayaran?->nama_metode ?? '-' }}</td>
                            <td>Rp {{ number_format((float) $item->nominal_diterapkan, 0, ',', '.') }}</td>
                            <td>{{ $item->status_pembayaran }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="7">Belum ada pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $pembayaran->links() }}
    </section>
@endsection
