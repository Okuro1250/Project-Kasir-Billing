@extends('layouts.app')

@section('title', 'Riwayat Transaksi - Kasir Billing')

@section('page-title', 'Riwayat Transaksi')

@section('content')
    <div class="page-stack">
        <div class="page-heading">
            <div><h2>Riwayat tagihan dan pembayaran</h2><p>Lihat status transaksi serta sisa tagihan pasien.</p></div>
            <div class="summary-card"><span>Total tunggakan aktif</span><strong>Rp {{ number_format($totalTunggakan, 0, ',', '.') }}</strong></div>
        </div>

        <section class="panel">
            <form method="GET" action="{{ route('transaksi.riwayat') }}" class="search-form">
                <div class="field"><label for="q">Cari</label><input id="q" name="q" value="{{ $q }}" placeholder="Kode, nama pasien, No. RM, atau NIM"></div>
                <div class="field">
                    <label for="status">Status pembayaran</label>
                    <select id="status" name="status">
                        <option value="">Semua status</option>
                        @foreach (['belum_dibayar' => 'Belum dibayar', 'dibayar_sebagian' => 'Dibayar sebagian', 'lunas' => 'Lunas'] as $value => $label)
                            <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="field"><label for="dari">Dari tanggal</label><input id="dari" name="dari" type="date" value="{{ $dari }}"></div>
                <div class="field"><label for="sampai">Sampai tanggal</label><input id="sampai" name="sampai" type="date" value="{{ $sampai }}"></div>
                <button class="button button-secondary" type="submit">Terapkan</button>
            </form>

            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Kode / Tanggal</th><th>Pasien</th><th>Metode</th><th>Total</th><th>Dibayar</th><th>Sisa</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($transaksi as $item)
                            <tr>
                                <td>{{ $item->kode_transaksi }}<br><span class="muted">{{ $item->tanggal_transaksi?->format('d/m/Y H:i') ?? '-' }}</span></td>
                                <td>{{ $item->pasien?->nama_pasien ?? '-' }}<br><span class="muted">{{ $item->pasien?->no_rm ?? '-' }}</span></td>
                                <td>
                                    {{ $item->pembayaran->where('status_pembayaran', 'berhasil')->pluck('metodePembayaran.nama_metode')->filter()->unique()->implode(', ') ?: '-' }}
                                </td>
                                <td>Rp {{ number_format((float) $item->total_akhir, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format((float) $item->total_dibayar, 0, ',', '.') }}</td>
                                <td>Rp {{ number_format((float) $item->sisa_tunggakan, 0, ',', '.') }}</td>
                                <td><span class="status-badge {{ $item->status_badge_class }}">{{ $item->status_label }}</span></td>
                                <td><a href="{{ route('transaksi.show', $item) }}">Detail</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="empty-state">Tidak ada transaksi pada periode ini.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination">{{ $transaksi->links() }}</div>
        </section>
    </div>
@endsection
