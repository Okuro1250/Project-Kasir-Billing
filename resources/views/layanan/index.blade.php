@extends('layouts.app')

@section('title', 'Tarif Layanan - Kasir Billing')

@section('page-title', 'Tarif Layanan')

@section('content')
    <div class="page-stack">
        <div class="page-heading">
            <div><h2>Katalog Layanan</h2><p>Kelola biaya layanan yang tersedia pada tagihan pasien.</p></div>
            <a class="button button-primary" href="{{ route('layanan.create') }}">Tambah item</a>
        </div>

        <section class="panel">
            <form method="GET" action="{{ route('tarif-layanan.index') }}" class="search-form">
                <div class="field"><label for="q">Cari item</label><input id="q" name="q" value="{{ $q }}" placeholder="Nama atau kode layanan"></div>
                <div class="field">
                    <label for="jenis">Jenis</label>
                    <select id="jenis" name="jenis">
                        <option value="">Semua jenis</option>
                        @foreach (['konsultasi', 'tindakan', 'obat', 'sks'] as $type)
                            <option value="{{ $type }}" @selected($jenis === $type)>{{ ucfirst($type) }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="button button-secondary" type="submit">Cari</button>
            </form>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Kode / item</th><th>Jenis</th><th>Tarif</th><th>Stok</th><th>Status</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($layanan as $item)
                            <tr>
                                <td><strong>{{ $item->kode_layanan }}</strong><br>{{ $item->nama_layanan }}</td>
                                <td>{{ $item->jenis_label }}</td>
                                <td>Rp {{ number_format((float) $item->tarif_layanan, 0, ',', '.') }}</td>
                                <td>{{ $item->jenis_item === 'obat' ? ($item->stok ?? 'Tidak dibatasi') : '-' }}</td>
                                <td><span class="status-badge {{ $item->is_active ? 'status-active' : 'status-inactive' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td><a href="{{ route('layanan.edit', $item) }}">Ubah</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="empty-state">Belum ada item layanan. Tambahkan item sebelum membuat tagihan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination">{{ $layanan->links() }}</div>
        </section>

        <section class="panel">
            <div class="panel-heading"><h2>Riwayat stok terbaru</h2></div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Tanggal</th><th>Item</th><th>Jenis</th><th>Perubahan</th><th>Petugas</th><th>Keterangan</th></tr></thead>
                    <tbody>
                        @forelse ($obatLogs as $log)
                            <tr>
                                <td>{{ $log->tanggal?->format('d/m/Y H:i') ?? '-' }}</td>
                                <td>{{ $log->layanan?->nama_layanan ?? '-' }}</td>
                                <td>{{ ucfirst($log->tipe) }}</td>
                                <td>{{ $log->stok_sebelum }} → {{ $log->stok_sesudah }}</td>
                                <td>{{ $log->user?->name ?? '-' }}</td>
                                <td>{{ $log->keterangan ?: '-' }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="empty-state">Belum ada riwayat perubahan stok.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
