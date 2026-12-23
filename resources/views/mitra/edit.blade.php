@extends('layouts.admin')
@section('title', 'Edit Kontak Mitra')
@section('page-title', 'Administrasi & Mitra')

@section('content')
@include('partials.administrasi-tabs')
<div class="panel">
    <h5 class="fw-bold mb-3">Edit Kontak Mitra</h5>
    <form action="{{ route('mitra.update', $mitra) }}" method="POST">
        @csrf @method('PUT')
        @include('mitra._form')
    </form>
</div>
@endsection