@extends('layouts.app')
@section('title', 'Metode Pembayaran')
@section('page-title', 'Metode Pembayaran')

@section('content')
    <section class="content-card">
        <h2>Tambah metode</h2>
        <form method="POST" action="{{ route('metode-pembayaran.store') }}" class="form-grid">
            @csrf
            <label class="field">Kode (tunai untuk pembayaran tunai)<input name="kode" maxlength="30" required></label>
            <label class="field">Nama metode<input name="nama_metode" maxlength="60" required></label>
            <label class="field">Keterangan<input name="keterangan" maxlength="255"></label>
            <button class="button" type="submit">Tambah</button>
        </form>
    </section>
    <section class="content-card">
        <div class="table-wrap">
            <table>
                <thead><tr><th>Kode</th><th>Nama</th><th>Pembayaran</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($metode as $item)
                        <tr>
                            <td>{{ $item->kode }}</td><td>{{ $item->nama_metode }}</td><td>{{ $item->pembayaran_count }}</td>
                            <td>{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                            <td>
                                <form method="POST" action="{{ route('metode-pembayaran.update', $item) }}" class="inline-form">
                                    @csrf @method('PUT')
                                    <input type="hidden" name="kode" value="{{ $item->kode }}">
                                    <input name="nama_metode" value="{{ $item->nama_metode }}" maxlength="60" required aria-label="Nama metode">
                                    <label><input type="checkbox" name="is_active" value="1" @checked($item->is_active)> Aktif</label>
                                    <button class="button button-secondary" type="submit">Simpan</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5">Belum ada metode pembayaran. Tambahkan minimal satu metode sebelum menerima pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
