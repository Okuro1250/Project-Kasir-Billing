@extends('layouts.app')
@section('title', 'Tambah Pengguna')
@section('page-title', 'Tambah Akun Pengguna')
@section('content')
<div class="dsm-card p-4" style="max-width:640px;">
    <form action="{{ route('users.store') }}" method="POST">
        @csrf
        <div class="row g-3">
            <div class="col-md-6"><label class="form-label small fw-semibold">Nama Lengkap *</label><input type="text" name="name" value="{{ old('name') }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Username *</label><input type="text" name="username" value="{{ old('username') }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Email *</label><input type="email" name="email" value="{{ old('email') }}" class="form-control" required></div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Password *</label><input type="password" name="password" class="form-control" minlength="6" required></div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Role *</label>
                <select name="role" class="form-select"><option value="kasir">Petugas Kasir</option><option value="petugas_klinik">Petugas Klinik / Dokter</option><option value="admin">Admin Kasir</option></select>
            </div>
            <div class="col-md-6"><label class="form-label small fw-semibold">Jabatan</label><input type="text" name="jabatan" value="{{ old('jabatan') }}" class="form-control"></div>
            <div class="col-12"><div class="form-check"><input class="form-check-input" type="checkbox" name="is_active" value="1" id="uAct" checked><label class="form-check-label small" for="uAct">Akun aktif</label></div></div>
        </div>
        <div class="d-flex gap-2 mt-4">
            <button type="submit" class="btn btn-dsm px-4">Simpan</button>
            <a href="{{ route('users.index') }}" class="btn btn-dsm-outline">Batal</a>
        </div>
    </form>
</div>
@endsection
