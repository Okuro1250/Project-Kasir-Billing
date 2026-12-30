@extends('layouts.app')

@section('title', 'Dokumen Klinis')
@section('page-title', 'Dokumen Klinis')

@section('content')
    <section class="content-card">
        <p><a class="button" href="{{ route('dokumen-klinis.create') }}">Terbitkan dokumen</a></p>
        <form method="GET" class="form-grid">
            <label class="field">Cari nomor dokumen, pasien, atau No. RM<input name="q" value="{{ $q }}"></label>
            <button class="button button-secondary" type="submit">Cari</button>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nomor</th><th>Jenis</th><th>Pasien</th><th>Tanggal</th><th>Status</th><th></th></tr></thead>
                <tbody>
                    @forelse ($dokumen as $item)
                        <tr>
                            <td>{{ $item->nomor_dokumen }}</td>
                            <td>{{ str_replace('_', ' ', ucfirst($item->jenis_dokumen)) }}</td>
                            <td>{{ $item->pasien->nama_pasien }} ({{ $item->pasien->no_rm }})</td>
                            <td>{{ $item->tanggal_terbit->format('d-m-Y') }}</td>
                            <td>{{ $item->status_validasi }}</td>
                            <td><a href="{{ route('dokumen-klinis.cetak', $item) }}">Cetak / PDF</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada dokumen klinis.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $dokumen->links() }}
    </section>
@endsection
