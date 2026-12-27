@extends('layouts.publik')

@section('isi')
<article class="wrap py-5"><h1 class="fw-bold">{{ $a['judul'] }}</h1><p class="teks small">{{ $a['tanggal'] }}</p><p class="teks">{{ $a['ringkasan'] }}</p><p><em>Isi lengkap artikel belum ditambahkan.</em></p><a href="{{ route('artikel') }}">Kembali ke daftar artikel</a></article>
@endsection
