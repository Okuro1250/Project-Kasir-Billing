@extends('layouts.app')

@section('title', 'Metode Pembayaran - Kasir Billing')

@section('page-title', 'Metode Pembayaran')

@section('content')
    <div class="page-stack">
        <div class="page-heading">
            <div>
                <h2>Metode Pembayaran</h2>
                <p>Atur metode yang akan tersedia saat kasir mencatat pembayaran pasien.</p>
            </div>
        </div>

        <section class="panel">
            <div class="panel-heading"><h2>Tambah metode</h2></div>
            <form method="POST" action="{{ route('metode-pembayaran.store') }}" class="field-grid">
                @csrf
                <div class="field">
                    <label for="kode">Kode</label>
                    <input id="kode" name="kode" value="{{ old('kode') }}" maxlength="30" placeholder="tunai, transfer, qris" required>
                </div>
                <div class="field">
                    <label for="nama_metode">Nama metode</label>
                    <input id="nama_metode" name="nama_metode" value="{{ old('nama_metode') }}" maxlength="60" required>
                </div>
                <div class="field">
                    <label for="keterangan">Keterangan</label>
                    <input id="keterangan" name="keterangan" value="{{ old('keterangan') }}" maxlength="255">
                </div>
                <div class="inline-actions"><button class="button button-primary" type="submit">Tambah metode</button></div>
            </form>
        </section>

        <section class="panel">
            <div class="panel-heading"><h2>Daftar metode aktif dan nonaktif</h2></div>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>Metode</th><th>Kode</th><th>Penggunaan</th><th>Status</th><th>Pengaturan</th></tr></thead>
                    <tbody>
                        @forelse ($metode as $item)
                            <tr>
                                <td>{{ $item->nama_metode }}<br><span class="muted">{{ $item->keterangan ?: '-' }}</span></td>
                                <td>{{ $item->kode }}</td>
                                <td>{{ $item->pembayaran_count }} pembayaran</td>
                                <td><span class="status-badge {{ $item->is_active ? 'status-active' : 'status-inactive' }}">{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                                <td>
                                    <form method="POST" action="{{ route('metode-pembayaran.update', $item) }}" class="form-stack">
                                        @csrf
                                        @method('PUT')
                                        <input name="kode" value="{{ $item->kode }}" maxlength="30" required>
                                        <input name="nama_metode" value="{{ $item->nama_metode }}" maxlength="60" required>
                                        <input name="keterangan" value="{{ $item->keterangan }}" maxlength="255" placeholder="Keterangan">
                                        <label class="checkbox-row">
                                            <input type="checkbox" name="is_active" value="1" @checked($item->is_active)>
                                            <span>Aktif</span>
                                        </label>
                                        <button class="button button-secondary" type="submit">Simpan</button>
                                    </form>
                                    @if ($item->pembayaran_count === 0)
                                        <form method="POST" action="{{ route('metode-pembayaran.destroy', $item) }}">
                                            @csrf
                                            @method('DELETE')
                                            <button class="button button-danger" type="submit">Hapus</button>
                                        </form>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="empty-state">Belum ada metode pembayaran. Tambahkan metode untuk mulai menerima pembayaran.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
@endsection
