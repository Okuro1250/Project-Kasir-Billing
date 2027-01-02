@extends('layouts.app')

@section('title', 'Tambah Item - Kasir Billing')

@section('page-title', 'Tambah Item Layanan')

@section('content')
    <div class="page-stack">
        <div class="page-heading">
            <div><h2>Item tagihan baru</h2><p>Item aktif tersedia untuk dipilih oleh kasir.</p></div>
            <a class="button button-secondary" href="{{ route('tarif-layanan.index') }}">Kembali ke katalog</a>
        </div>
        <section class="panel">
            <form method="POST" action="{{ route('layanan.store') }}" class="form-stack">
                @csrf
                @include('layanan._form')
                <button class="button button-primary" type="submit">Simpan item</button>
            </form>
        </section>
    </div>
@endsection
