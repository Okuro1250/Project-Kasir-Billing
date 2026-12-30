@extends('layouts.app')
@section('title', 'Rekam Medis')
@section('page-title', 'Rekam Medis Elektronik')

@section('content')
    <section class="content-card">
        <p><a class="button" href="{{ route('rekam-medis.create') }}">Buat kunjungan</a></p>
        <form method="GET" class="form-grid">
            <label class="field">Cari pasien atau nomor kunjungan<input name="q" value="{{ $q }}"></label>
            <button class="button button-secondary" type="submit">Cari</button>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>No. kunjungan</th><th>Tanggal</th><th>Pasien</th><th>Poli</th><th>Keluhan</th><th></th></tr></thead>
                <tbody>
                    @forelse ($records as $record)
                        <tr>
                            <td>{{ $record->no_kunjungan }}</td><td>{{ $record->tanggal_periksa->format('d-m-Y H:i') }}</td>
                            <td>{{ $record->pasien->nama_pasien }}</td><td>{{ $record->poli_tujuan }}</td><td>{{ $record->keluhan }}</td>
                            <td><a href="{{ route('rekam-medis.show', $record) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada rekam medis.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $records->links() }}
    </section>
@endsection
