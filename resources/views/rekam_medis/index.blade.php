@extends('layouts.app')

@section('title', 'Rekam Medis - Kasir Billing')

@section('page-title', 'Rekam Medis')

@section('content')
    <div class="page-stack">
        <div class="page-heading">
            <div>
                <h2>Antrean Rekam Medis</h2>
                <p>Lihat kunjungan pasien dan status tagihan yang diteruskan ke kasir.</p>
            </div>
            @if (in_array(auth()->user()->role, ['admin', 'petugas_klinik'], true))
                <a class="button button-primary" href="{{ route('rekam-medis.create') }}">Catat kunjungan</a>
            @endif
        </div>

        <section class="panel">
            <form method="GET" action="{{ route('rekam-medis.index') }}" class="search-form">
                <div class="field">
                    <label for="q">Cari kunjungan atau pasien</label>
                    <input id="q" name="q" value="{{ $q }}" placeholder="No. kunjungan, nama pasien, No. RM, atau NIM">
                </div>
                <button class="button button-secondary" type="submit">Cari</button>
            </form>
            <div class="table-wrap">
                <table class="data-table">
                    <thead>
                        <tr><th>Kunjungan</th><th>Pasien</th><th>Poli / Keluhan</th><th>Tagihan</th><th>Terakhir diperbarui</th><th></th></tr>
                    </thead>
                    <tbody>
                        @forelse ($records as $record)
                            <tr>
                                <td>
                                    <strong>{{ $record->no_kunjungan }}</strong><br>
                                    <span class="muted">{{ $record->tanggal_periksa?->format('d/m/Y H:i') ?? '-' }}</span>
                                </td>
                                <td>{{ $record->pasien?->nama_pasien ?? 'Pasien tidak tersedia' }}<br><span class="muted">{{ $record->pasien?->no_rm ?? '-' }}</span></td>
                                <td>{{ $record->poli_tujuan }}<br><span class="muted">{{ \Illuminate\Support\Str::limit($record->keluhan ?: 'Tidak ada keluhan', 70) }}</span></td>
                                <td>
                                    @if ($record->transaksi)
                                        <span class="status-badge {{ $record->transaksi->status_badge_class }}">{{ $record->transaksi->status_label }}</span><br>
                                        <span class="muted">Rp {{ number_format((float) $record->transaksi->total_akhir, 0, ',', '.') }}</span>
                                    @else
                                        <span class="status-badge status-menunggu">Belum dibuat</span>
                                    @endif
                                </td>
                                <td>{{ $record->updated_at?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td><a href="{{ route('rekam-medis.show', $record) }}">Lihat RME</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="empty-state">Belum ada rekam medis yang masuk.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination">{{ $records->links() }}</div>
        </section>
    </div>
@endsection
