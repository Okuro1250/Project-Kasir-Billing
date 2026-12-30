@extends('layouts.app')
@section('title', 'Surat Keterangan Sehat')
@section('page-title', 'Surat Keterangan Sehat')

@section('content')
    <section class="content-card">
        <p><a class="button" href="{{ route('sks.create') }}">Terbitkan SKS</a></p>
        <form method="GET" class="form-grid">
            <label class="field">Cari nomor surat atau pasien<input name="q" value="{{ $q }}"></label>
            <label class="field">Status
                <select name="status">
                    <option value="">Semua</option>
                    <option value="menunggu" @selected($status === 'menunggu')>Menunggu</option>
                    <option value="tervalidasi" @selected($status === 'tervalidasi')>Tervalidasi</option>
                </select>
            </label>
            <button class="button button-secondary" type="submit">Cari</button>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nomor surat</th><th>Tanggal</th><th>Pasien</th><th>Keperluan</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($sksList as $item)
                        <tr>
                            <td>{{ $item->nomor_surat }}</td><td>{{ $item->tanggal_terbit->format('d-m-Y') }}</td>
                            <td>{{ $item->pasien->nama_pasien }}</td><td>{{ $item->keperluan }}</td><td>{{ $item->status_validasi }}</td>
                            <td>
                                <a href="{{ route('sks.cetak', $item) }}">Cetak / PDF</a>
                                @if ($item->status_validasi === 'menunggu')
                                    <form method="POST" action="{{ route('sks.validasi', $item) }}" class="inline-form">
                                        @csrf @method('PATCH')
                                        <button class="button button-secondary" type="submit">Validasi</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada SKS.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        {{ $sksList->links() }}
    </section>
@endsection
