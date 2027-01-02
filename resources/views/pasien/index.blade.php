@extends('layouts.app')

@section('title', 'Data Pasien - Kasir Billing')

@section('page-title', 'Data Pasien')

@section('content')
    <div class="page-stack">
        <div class="page-heading">
            <div>
                <h2>Data Pasien</h2>
                <p>Kelola data pasien untuk kunjungan RME dan pencatatan tagihan.</p>
            </div>
            <a class="button button-primary" href="{{ route('pasien.create') }}">Daftarkan pasien</a>
        </div>

        <section class="panel">
            <form method="GET" action="{{ route('pasien.index') }}" class="search-form">
                <div class="field">
                    <label for="q">Cari pasien</label>
                    <input id="q" name="q" value="{{ $q }}" placeholder="Nama, No. RM, NIM/KTM, atau telepon">
                </div>
                <div class="field">
                    <label for="status">Status warga</label>
                    <select id="status" name="status">
                        <option value="">Semua status</option>
                        @foreach (['mahasiswa_unisa' => 'Mahasiswa UNISA', 'sivitas_unisa' => 'Sivitas UNISA', 'umum' => 'Umum'] as $value => $label)
                            <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <button class="button button-secondary" type="submit">Cari</button>
            </form>
            <div class="table-wrap">
                <table class="data-table">
                    <thead><tr><th>No. RM</th><th>Nama pasien</th><th>Identitas</th><th>Status warga</th><th>Poli</th><th></th></tr></thead>
                    <tbody>
                        @forelse ($pasien as $item)
                            <tr>
                                <td>{{ $item->no_rm }}</td>
                                <td>{{ $item->nama_pasien }}</td>
                                <td>{{ $item->nim_ktm ?: '-' }}</td>
                                <td>{{ $item->status_warga_label }}</td>
                                <td>{{ $item->poli_tujuan }}</td>
                                <td><a href="{{ route('pasien.show', $item) }}">Detail</a></td>
                            </tr>
                        @empty
                            <tr><td colspan="6" class="empty-state">Belum ada data pasien. Daftarkan pasien untuk memulai kunjungan atau tagihan.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <div class="pagination">{{ $pasien->links() }}</div>
        </section>
    </div>
@endsection
