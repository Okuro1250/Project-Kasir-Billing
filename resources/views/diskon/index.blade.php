@extends('layouts.app')

@section('title', 'Diskon & Potongan Harga')

@section('content')
<div style="padding:20px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px;">
        <h2 style="margin:0;">Diskon & Potongan Harga</h2>
        <a href="{{ route('diskon.create') }}" style="padding:8px 14px;background:#0f5132;color:#fff;text-decoration:none;border-radius:6px;">
            + Tambah Diskon
        </a>
    </div>

    @if(session('success'))
        <div style="padding:10px 14px;background:#d1e7dd;color:#0f5132;border-radius:6px;margin-bottom:14px;">
            {{ session('success') }}
        </div>
    @endif

    <table border="1" cellpadding="8" cellspacing="0" width="100%" style="background:#fff;border-collapse:collapse;">
        <thead>
            <tr style="background:#f1f5f9;text-align:left;">
                <th>Nama Diskon</th>
                <th>Jenis</th>
                <th>Nilai</th>
                <th>Target Warga</th>
                <th>SKS</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($diskon as $item)
                <tr>
                    <td>
                        <strong>{{ $item->nama_diskon }}</strong>
                        @if($item->keterangan)
                            <div style="font-size:12px;color:#64748b;">{{ $item->keterangan }}</div>
                        @endif
                    </td>
                    <td>{{ $item->kategori_diskon }}</td>
                    <td>
                        @if($item->kategori_diskon === 'persen')
                            {{ $item->nilai_diskon }}%
                        @else
                            Rp {{ number_format($item->nilai_diskon, 0, ',', '.') }}
                        @endif
                    </td>
                    <td>{{ $item->target_warga ?? '-' }}</td>
                    <td>{{ $item->berlaku_untuk_sks ? 'Ya' : 'Tidak' }}</td>
                    <td>{{ $item->status_diskon }}</td>
                    <td>
                        <a href="{{ route('diskon.edit', $item) }}">Edit</a>
                        <form action="{{ route('diskon.destroy', $item) }}" method="POST" style="display:inline;" onsubmit="return confirm('Hapus diskon ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" style="background:none;border:none;color:#b91c1c;cursor:pointer;padding:0;margin-left:6px;">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center;">Belum ada data diskon.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

    <div style="margin-top:12px;">
        {{ $diskon->links() }}
    </div>
</div>
@endsection