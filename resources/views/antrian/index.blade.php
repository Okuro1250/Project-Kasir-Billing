@extends('layouts.app')

@section('title', 'Antrean Klinik')
@section('page-title', 'Antrean Klinik')

@section('content')
    @if (auth()->user()->role !== 'kasir')
        <section class="content-card">
            <h2>Daftarkan antrean</h2>
            <form method="POST" action="{{ route('antrian.store') }}" class="form-grid">
                @csrf
                <label class="field">Pasien
                    <select name="pasien_id" required>
                        <option value="">Pilih pasien</option>
                        @foreach ($pasienList as $pasien)
                            <option value="{{ $pasien->id }}">{{ $pasien->no_rm }} — {{ $pasien->nama_pasien }}</option>
                        @endforeach
                    </select>
                </label>
                <label class="field">Poli tujuan<input name="poli_tujuan" maxlength="60" required></label>
                <label class="field">Catatan<input name="catatan" maxlength="500"></label>
                <button class="button" type="submit">Buat antrean</button>
            </form>
        </section>
    @endif

    <section class="content-card">
        <form method="GET" class="form-grid">
            <label class="field">Tanggal<input type="date" name="tanggal" value="{{ $tanggal }}"></label>
            <label class="field">Poli
                <select name="poli">
                    <option value="">Semua poli</option>
                    @foreach ($poliList as $namaPoli)
                        <option value="{{ $namaPoli }}" @selected($poli === $namaPoli)>{{ $namaPoli }}</option>
                    @endforeach
                </select>
            </label>
            <button class="button button-secondary" type="submit">Tampilkan</button>
            <a class="button" href="{{ route('antrian.resep') }}">Antrean resep</a>
        </form>
        <div class="table-wrap">
            <table>
                <thead><tr><th>Nomor</th><th>Pasien</th><th>Poli</th><th>Kunjungan</th><th>Status</th><th>Riwayat / Ubah status</th></tr></thead>
                <tbody>
                    @forelse ($antrian as $item)
                        <tr>
                            <td>{{ $item->nomor_antrian }}</td>
                            <td>{{ $item->pasien->nama_pasien }} ({{ $item->pasien->no_rm }})</td>
                            <td>{{ $item->poli_tujuan }}</td>
                            <td>{{ $item->rekamMedis?->no_kunjungan ?? '-' }}</td>
                            <td>{{ $item->status->nama_status }}</td>
                            <td>
                                @foreach ($item->riwayatStatus as $riwayat)
                                    <div>{{ $riwayat->berubah_pada->format('H:i') }} — {{ $riwayat->statusSesudah->nama_status }}</div>
                                @endforeach
                                @if (auth()->user()->role !== 'kasir' && ! $item->status->is_final)
                                    <form method="POST" action="{{ route('antrian.status', $item) }}" class="inline-form">
                                        @csrf @method('PATCH')
                                        <select name="status_id" required>
                                            @foreach ($statuses as $status)
                                                @if (! $status->is_final || $status->kode === 'batal')
                                                    <option value="{{ $status->id }}" @selected($item->status_id === $status->id)>{{ $status->nama_status }}</option>
                                                @endif
                                            @endforeach
                                        </select>
                                        <button class="button button-secondary" type="submit">Perbarui</button>
                                    </form>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6">Belum ada antrean pada tanggal tersebut.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
