@extends('layouts.app')
@section('title', 'Edit Diskon')
@section('page-title', 'Edit Aturan Diskon')

@section('content')
    <section class="content-card">
        <form method="POST" action="{{ route('diskon.update', $diskon) }}">
            @csrf @method('PUT')
            @include('diskon.form', ['diskon' => $diskon])
            <button class="button" type="submit">Simpan perubahan</button>
        </form>
    </section>
@endsection
