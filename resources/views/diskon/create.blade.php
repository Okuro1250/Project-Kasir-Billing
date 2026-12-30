@extends('layouts.app')
@section('title', 'Tambah Diskon')
@section('page-title', 'Tambah Aturan Diskon')

@section('content')
    <section class="content-card">
        <form method="POST" action="{{ route('diskon.store') }}">
            @csrf
            @include('diskon.form', ['diskon' => null])
            <button class="button" type="submit">Simpan</button>
        </form>
    </section>
@endsection
