@extends('layouts.app')

@section('title', 'Ubah Item - Kasir Billing')

@section('page-title', 'Ubah Item Layanan')

@section('content')
    <div class="page-stack">
        <div class="page-heading">
            <div><h2>{{ $layanan->nama_layanan }}</h2><p>Perbarui tarif dan ketersediaan item.</p></div>
            <a class="button button-secondary" href="{{ route('tarif-layanan.index') }}">Kembali ke katalog</a>
        </div>
        <section class="panel">
            <form method="POST" action="{{ route('layanan.update', $layanan) }}" class="form-stack">
                @csrf
                @method('PUT')
                @include('layanan._form')
                <div class="inline-actions">
                    <button class="button button-primary" type="submit">Simpan perubahan</button>
                    <a class="button button-secondary" href="{{ route('tarif-layanan.index') }}">Batal</a>
                </div>
            </form>
        </section>
    </div>
@endsection
