@extends('layouts.admin')
@section('title', 'Tambah Kontak Mitra')
@section('page-title', 'Administrasi & Mitra')

@section('content')
@include('partials.administrasi-tabs')
<div class="panel">
    <h5 class="fw-bold mb-3">Tambah Kontak Mitra</h5>
    <form action="{{ route('mitra.store') }}" method="POST">
        @csrf
        @include('mitra._form')
    </form>
</div>
@endsection