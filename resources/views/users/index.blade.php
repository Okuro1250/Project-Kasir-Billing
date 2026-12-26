@extends('layouts.app')
@section('title', 'Kelola Pengguna')
@section('page-title', 'Pengguna &amp; Hak Akses')
@section('page-subtitle', 'Manajemen akun Admin Kasir, Petugas Kasir, dan Petugas Klinik (FR-01)')

@section('topbar-actions')
    <a href="{{ route('users.create') }}" class="btn btn-dsm btn-sm px-3"><i class="bi bi-person-plus me-1"></i> Tambah Pengguna</a>
@endsection

@section('content')
<div class="dsm-card overflow-hidden">
    <div class="table-responsive">
        <table class="table mb-0">
            <thead><tr><th>Nama</th><th>Username / Email</th><th>Role</th><th>Jabatan</th><th>Status</th><th class="text-end">Aksi</th></tr></thead>
            <tbody>
                @foreach($users as $u)
                <tr>
                    <td class="fw-medium">{{ $u->name }}</td>
                    <td class="small"><code>{{ $u->username }}</code><div class="text-muted">{{ $u->email }}</div></td>
                    <td><span class="dsm-badge {{ $u->role === 'admin' ? 'status-lunas' : ($u->role === 'kasir' ? 'badge-dsm' : 'status-sebagian') }}">{{ $u->role_label }}</span></td>
                    <td class="small">{{ $u->jabatan ?: '-' }}</td>
                    <td><span class="dsm-badge {{ $u->is_active ? 'status-lunas' : 'status-menunggu' }}">{{ $u->is_active ? 'Aktif' : 'Nonaktif' }}</span></td>
                    <td class="text-end"><a href="{{ route('users.edit', $u) }}" class="btn btn-dsm-outline btn-sm">Edit</a></td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
