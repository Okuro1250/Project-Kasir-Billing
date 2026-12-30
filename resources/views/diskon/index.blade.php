@extends('layouts.app')
@section('title', 'Diskon')
@section('page-title', 'Aturan Diskon')

@section('content')
    <section class="content-card">
        <p><a class="button" href="{{ route('diskon.create') }}">Tambah diskon</a></p>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nama</th><th>Kategori</th><th>Nilai</th><th>Target</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($diskon as $item)
                        <tr>
                            <td>{{ $item->nama_diskon }}</td><td>{{ $item->kategori_diskon }}</td><td>{{ $item->label_nilai }}</td>
                            <td>{{ $item->target_warga ?? 'Semua' }}</td><td>{{ $item->status_diskon }}</td>
                            <td>
                                <a href="{{ route('diskon.edit', $item) }}">Edit</a>
                                <form method="POST" action="{{ route('diskon.destroy', $item) }}" class="inline-form">
                                    @csrf @method('DELETE')
                                    <button class="button button-secondary" type="submit">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada aturan diskon.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $diskon->links() }}
    </section>
@endsection
