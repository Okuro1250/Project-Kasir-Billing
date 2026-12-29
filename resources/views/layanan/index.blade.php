@extends('layouts.app')

@section('title', 'Tarif Layanan')

@section('content')
<div style="padding:20px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;gap:12px;flex-wrap:wrap;">
        <h2 style="margin:0;">Tarif Layanan & Stok Obat</h2>
        <a href="{{ route('layanan.create') }}" style="padding:8px 14px;background:#0f5132;color:#fff;text-decoration:none;border-radius:6px;">
            + Tambah Layanan
        </a>
    </div>

    @if(session('success'))
        <div style="padding:10px 14px;background:#d1e7dd;color:#0f5132;border-radius:6px;margin-bottom:14px;">
            {{ session('success') }}
        </div>
    @endif

    @if(session('error'))
        <div style="padding:10px 14px;background:#fee2e2;color:#991b1b;border-radius:6px;margin-bottom:14px;">
            {{ session('error') }}
        </div>
    @endif

    <form method="GET" action="{{ route('layanan.index') }}" style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap;">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari kode / nama layanan..." style="padding:8px;min-width:220px;">
        <select name="jenis" style="padding:8px;">
            <option value="">Semua Jenis</option>
            <option value="konsultasi" @selected($jenis === 'konsultasi')>Konsultasi</option>
            <option value="tindakan" @selected($jenis === 'tindakan')>Tindakan</option>
            <option value="obat" @selected($jenis === 'obat')>Obat</option>
            <option value="sks" @selected($jenis === 'sks')>SKS</option>
        </select>
        <button type="submit" style="padding:8px 14px;background:#1f2937;color:#fff;border:none;border-radius:6px;cursor:pointer;">Filter</button>
        <a href="{{ route('layanan.index') }}" style="padding:8px 12px;text-decoration:none;">Reset</a>
    </form>

    <table border="1" cellpadding="8" cellspacing="0" width="100%" style="background:#fff;border-collapse:collapse;">
        <thead>
            <tr style="background:#f1f5f9;text-align:left;">
                <th>Kode</th>
                <th>Nama Layanan</th>
                <th>Jenis</th>
                <th>Tarif</th>
                <th>Stok</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($layanan as $item)
                <tr>
                    <td>{{ $item->kode_layanan }}</td>
                    <td>
                        <strong>{{ $item->nama_layanan }}</strong>
                        @if($item->deskripsi_layanan)
                            <div style="font-size:12px;color:#64748b;">{{ $item->deskripsi_layanan }}</div>
                        @endif
                    </td>
                    <td>{{ $item->jenis_item }}</td>
                    <td>Rp {{ number_format($item->tarif_layanan, 0, ',', '.') }}{{ $item->satuan ? ' / ' . $item->satuan : '' }}</td>
                    <td>
                        @if($item->jenis_item === 'obat')
                            {{ $item->stok ?? 0 }}
                            <form action="{{ route('layanan.stok', $item) }}" method="POST" style="display:flex;gap:4px;margin-top:6px;flex-wrap:wrap;">
                                @csrf
                                <select name="tipe" style="padding:3px;">
                                    <option value="masuk">+ Masuk</option>
                                    <option value="keluar">- Keluar</option>
                                </select>
                                <input type="number" name="jumlah" min="1" placeholder="Qty" required style="width:65px;padding:3px;">
                                <input type="text" name="keterangan" placeholder="Ket." style="width:95px;padding:3px;">
                                <button type="submit" style="padding:3px 8px;background:#0f5132;color:#fff;border:none;border-radius:4px;cursor:pointer;">OK</button>
                            </form>
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $item->is_active ? 'Aktif' : 'Nonaktif' }}</td>
                    <td>
                        <a href="{{ route('layanan.edit', $item) }}">Edit</a>
                        <form action="{{ route('layanan.destroy', $item) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus layanan ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:none;border:none;color:#b91c1c;cursor:pointer;padding:0;margin-left:6px;">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">Belum ada data layanan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:12px;">
        {{ $layanan->links() }}
    </div>

    <h3 style="margin-top:28px;">Riwayat Mutasi Obat Terbaru</h3>
    <table border="1" cellpadding="8" cellspacing="0" width="100%" style="background:#fff;border-collapse:collapse;">
        <thead>
            <tr style="background:#f1f5f9;text-align:left;">
                <th>Tanggal</th>
                <th>Obat</th>
                <th>Tipe</th>
                <th>Jumlah</th>
                <th>Stok</th>
                <th>Petugas</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($obatLogs as $log)
                <tr>
                    <td>{{ $log->tanggal }}</td>
                    <td>{{ $log->layanan->nama_layanan ?? '-' }}</td>
                    <td>{{ $log->tipe }}</td>
                    <td>{{ $log->jumlah }}</td>
                    <td>{{ $log->stok_sebelum }} &rarr; {{ $log->stok_sesudah }}</td>
                    <td>{{ $log->user->name ?? '-' }}</td>
                    <td>{{ $log->keterangan }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">Belum ada log mutasi obat.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection