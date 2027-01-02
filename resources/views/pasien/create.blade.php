@extends('layouts.app')

@section('title', 'Daftarkan Pasien - Kasir Billing')

@section('page-title', 'Daftarkan Pasien')

@section('content')
    <div class="page-stack">
        <div class="page-heading">
            <div><h2>Data pasien baru</h2><p>Lengkapi identitas pasien sebelum membuat RME atau tagihan.</p></div>
            <a class="button button-secondary" href="{{ route('pasien.index') }}">Kembali ke data pasien</a>
        </div>
        <section class="panel">
            <form method="POST" action="{{ route('pasien.store') }}" class="form-stack">
                @csrf
                @include('pasien._form')
                <div class="inline-actions">
                    <button class="button button-primary" type="submit">Simpan pasien</button>
                    <a class="button button-secondary" href="{{ route('pasien.index') }}">Batal</a>
                </div>
            </form>
        </section>
    </div>
@endsection
