@extends('layouts.app')

@section('title', 'Ubah Data Pasien - Kasir Billing')

@section('page-title', 'Ubah Data Pasien')

@section('content')
    <div class="page-stack">
        <div class="page-heading">
            <div><h2>{{ $pasien->nama_pasien }}</h2><p>Perbarui identitas pasien.</p></div>
            <a class="button button-secondary" href="{{ route('pasien.show', $pasien) }}">Kembali ke detail</a>
        </div>
        <section class="panel">
            <form method="POST" action="{{ route('pasien.update', $pasien) }}" class="form-stack">
                @csrf
                @method('PUT')
                @include('pasien._form')
                <div class="inline-actions">
                    <button class="button button-primary" type="submit">Simpan perubahan</button>
                    <a class="button button-secondary" href="{{ route('pasien.show', $pasien) }}">Batal</a>
                </div>
            </form>
        </section>
    </div>
@endsection
