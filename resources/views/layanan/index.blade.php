@extends('layouts.app')
@section('title', 'Tarif dan Persediaan')
@section('page-title', 'Tarif Layanan dan Persediaan')

@section('content')
    <section class="content-card">
        <p><a class="button" href="{{ route('layanan.create') }}">Tambah layanan / obat</a></p>
        <form method="GET" class="form-grid">
            <label class="field">Cari nama atau kode<input name="q" value="{{ $q }}"></label>
            <label class="field">Jenis
                <select name="jenis">
                    <option value="">Semua</option>
                    @foreach (['konsultasi', 'tindakan', 'obat', 'sks'] as $jenisItem)
                        <option value="{{ $jenisItem }}" @selected($jenis === $jenisItem)>{{ ucfirst($jenisItem) }}</option>
                    @endforeach
                </select>
            </label>
            <button class="button button-secondary" type="submit">Filter</button>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Kode</th><th>Nama</th><th>Jenis</th><th>Tarif</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($layanan as $item)
                        <tr>
                            <td>{{ $item->kode_layanan }}</td><td>{{ $item->nama_layanan }}</td><td>{{ $item->jenis_label }}</td>
                            <td>Rp {{ number_format((float) $item->tarif_layanan, 0, ',', '.') }}</td>
                            <td>{{ $item->stok ?? '-' }}</td><td>{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                            <td>
                                <a href="{{ route('layanan.edit', $item) }}">Edit</a>
                                @if ($item->jenis_item === 'obat')
                                    <form method="POST" action="{{ route('layanan.stok', $item) }}" class="inline-form">
                                        @csrf
                                        <select name="tipe"><option value="masuk">Stok masuk</option><option value="keluar">Stok keluar</option></select>
                                        <input name="jumlah" type="number" min="1" value="1" required aria-label="Jumlah">
                                        <button class="button button-secondary" type="submit">Ubah stok</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="7">Belum ada layanan atau persediaan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $layanan->links() }}
    </section>
    <section class="content-card">
        <h2>Pergerakan stok terkini</h2>
        @forelse ($obatLogs as $log)
            <p>{{ $log->tanggal->format('d-m-Y H:i') }} — {{ $log->layanan->nama_layanan }} — {{ $log->tipe }} {{ $log->jumlah }} ({{ $log->stok_sebelum }} → {{ $log->stok_sesudah }})</p>
        @empty
            <p>Belum ada riwayat stok.</p>
        @endforelse
    </section>
@endsection
