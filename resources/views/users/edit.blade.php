@extends('layouts.app')
@section('title', 'Edit Pengguna')
@section('page-title', 'Edit Akun ' . $user->name)
@section('content')
<div class="dsm-card p-4" style="max-width:640px;">
    <form action="{{ route('users.update', $user) }}" method="POST">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label small fw-semibold">Nama Lengkap *</label><input type="text" name="name" value="{{ old('name', $user->name) }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Username *</label><input type="text" name="username" value="{{ old('username', $user->username) }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Email *</label><input type="email" name="email" value="{{ old('email', $user->email) }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Password Baru (opsional)</label><input type="password" name="password" class="form-control" minlength="6" placeholder="Kosongkan jika tetap"></div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Role *</label>
                <select name="role" class="form-select">
                    <option value="kasir" {{ $user->role === 'kasir' ? 'selected' : '' }}>Petugas Kasir</option>
                    <option value="petugas_klinik" {{ $user->role === 'petugas_klinik' ? 'selected' : '' }}>Petugas Klinik / Dokter</option>
                    <option value="admin" {{ $user->role === 'admin' ? 'selected' : '' }}>Admin Kasir</option>
                </select>
            </div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Jabatan</label><input type="text" name="jabatan" value="{{ old('jabatan', $user->jabatan) }}" class="form-control"></div>
            <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="uAct" {{ $user->is_active ? 'checked' : '' }}><label class="form-check-label small" for="uAct">Akun aktif</label></div></div>
        </div>
        <div class="d-flex justify-content-between mt-4">
            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-dsm px-4">Perbarui</button>
                <a href="{{ route('users.index') }}" class="btn btn-dsm-outline">Batal</a>
            </div>
            @if($user->id !== auth()->id())
            <button type="button" class="btn btn-outline-danger btn-sm" onclick="if(confirm('Hapus akun ini?')) document.getElementById('delUser').submit()">Hapus</button>
            @endif
        </div>
    </form>
    <form id="delUser" action="{{ route('users.destroy', $user) }}" method="POST" class="d-none">@csrf @method('DELETE')</form>
</div>
@endsection
