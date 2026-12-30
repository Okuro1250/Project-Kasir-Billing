
@extends('layouts.app')

@section('title', 'Dokumen dari RME')
@section('page-title', 'Dokumen dari RME')

@section('content')
    <section class="content-card">
        <h3>Daftar Dokumen RME</h3>
        <p>Dokumen yang diterima dari sistem Rekam Medis Elektronik.</p>

        <form method="GET" action="{{ route('dokumen-rme.index') }}">
            <div class="form-grid">
                <label class="field">
                    Cari dokumen
                    <input
                        type="text"
                        name="q"
                        value="{{ $q }}"
                        placeholder="Nama pasien, nomor RM, atau nama file"
                    >
                </label>
            </div>

            <button class="button" type="submit">Cari</button>
            <a class="button button-secondary"
               href="{{ route('dokumen-rme.index') }}">Reset</a>
        </form>

        <div style="overflow-x: auto; margin-top: 20px;">
            <table>
                <thead>
                    <tr>
                        <th>No.</th>
                        <th>Pasien</th>
                        <th>Jenis Dokumen</th>
                        <th>Nama File</th>
                        <th>Tanggal Terbit</th>
                        <th>Format</th>
                        <th>Aksi</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($dokumen as $item)
                        <tr>
                            <td>{{ $loop->iteration + $dokumen->firstItem() - 1 }}</td>
                            <td>
                                {{ $item->nama_pasien ?? '-' }}
                                <br>
                                <small>No. RM: {{ $item->no_rm }}</small>
                            </td>
                            <td>{{ str_replace('_', ' ', ucfirst($item->jenis_dokumen)) }}</td>
                            <td>{{ $item->nama_file }}</td>
                            <td>{{ $item->tanggal_terbit?->format('d-m-Y') ?? '-' }}</td>
                            <td>{{ $item->mime_type ?? '-' }}</td>
                            <td>
                                @if ($item->file_url)
                                    <a href="{{ $item->file_url }}"
                                       target="_blank"
                                       rel="noopener noreferrer">
                                        Lihat Dokumen
                                    </a>
                                @else
                                    <span>File belum tersedia</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" style="text-align: center;">
                                Belum ada dokumen dari RME.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div style="margin-top: 20px;">
            {{ $dokumen->links() }}
        </div>
    </section>
@endsection
