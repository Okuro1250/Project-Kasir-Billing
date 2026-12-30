@extends('layouts.app')
@section('title', 'Pendaftaran Pasien')
@section('page-title', 'Pendaftaran Pasien')

@section('content')
    <section class="content-card">
        <p><a class="button" href="{{ route('pasien.create') }}">Daftarkan pasien</a></p>
        <form method="GET" class="form-grid">
            <label class="field">Cari nama, No. RM, NIM, atau telepon<input name="q" value="{{ $q }}"></label>
            <label class="field">Status warga
                <select name="status">
                    <option value="">Semua</option>
                    @foreach (['mahasiswa_unisa' => 'Mahasiswa UNISA', 'sivitas_unisa' => 'Sivitas UNISA', 'umum' => 'Umum'] as $value => $label)
                        <option value="{{ $value }}" @selected($status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
            </label>
            <button class="button button-secondary" type="submit">Cari</button>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>No. RM</th><th>Nama</th><th>Status warga</th><th>Poli</th><th>Telepon</th><th></th></tr></thead>
                <tbody>
                    @forelse ($pasien as $item)
                        <tr>
                            <td>{{ $item->no_rm }}</td><td>{{ $item->nama_pasien }}</td><td>{{ $item->status_warga_label }}</td>
                            <td>{{ $item->poli_tujuan }}</td><td>{{ $item->no_telepon ?? '-' }}</td>
                            <td><a href="{{ route('pasien.show', $item) }}">Detail</a> | <a href="{{ route('pasien.edit', $item) }}">Edit</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada pasien.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $pasien->links() }}
    </section>
@endsection
