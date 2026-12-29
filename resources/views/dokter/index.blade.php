@extends('layouts.app')

@section('title', 'Database Dokter')

@section('content')
<div style="padding:20px;">
    <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:14px;gap:12px;flex-wrap:wrap;">
        <div>
            <h2 style="margin:0;">Database Dokter</h2>
            <div style="font-size:13px;color:#64748b;margin-top:4px;">
                data dokter & status tarif menunggu/mengikuti sistem.
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('dokter.index') }}" style="display:flex;gap:8px;margin-bottom:14px;flex-wrap:wrap;">
        <input type="text" name="q" value="{{ $q }}" placeholder="Cari ID / nama dokter / poli..." style="padding:8px;min-width:240px;">
        <select name="status" style="padding:8px;">
            <option value="">Semua Status</option>
            <option value="aktif" @selected($status === 'aktif')>Aktif</option>
            <option value="nonaktif" @selected($status === 'nonaktif')>Nonaktif</option>
        </select>
        <button type="submit" style="padding:8px 14px;background:#0f5132;color:#fff;border:none;border-radius:6px;cursor:pointer;">Filter</button>
        <a href="{{ route('dokter.index') }}" style="padding:8px 12px;text-decoration:none;">Reset</a>
    </form>

    <table border="1" cellpadding="8" cellspacing="0" width="100%" style="background:#fff;border-collapse:collapse;">
        <thead>
            <tr style="background:#f1f5f9;text-align:left;">
                <th>ID Dokter</th>
                <th>Nama Dokter</th>
                <th>Spesialisasi / Poli</th>
                <th>Jadwal</th>
                <th>Info Tarif</th>
                <th>Status</th>
            </tr>
        </thead>
        <tbody>
            @forelse($dokter as $item)
                <tr>
                    <td>{{ $item['id_dokter'] }}</td>
                    <td><strong>{{ $item['nama_dokter'] }}</strong></td>
                    <td>{{ $item['spesialisasi'] }} — {{ $item['poli'] }}</td>
                    <td>{{ $item['jadwal'] }}</td>
                    <td>{{ $item['tarif_status'] }}</td>
                    <td>{{ $item['status'] }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" style="text-align:center;">Belum ada data dokter.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection