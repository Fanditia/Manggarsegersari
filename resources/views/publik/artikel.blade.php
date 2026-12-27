@extends('layouts.publik')

@section('isi')
<div class="wrap py-5"><div class="row g-5"><div class="col-md-8">
@forelse($artikel as $a)
<article class="border-bottom pb-4 mb-5"><h2 class="fw-bold"><a class="text-dark text-decoration-none" href="{{ route('artikel.show', $a['slug']) }}">{{ $a['judul'] }}</a></h2><p class="teks small">manggarsegersari &nbsp; {{ $a['tanggal'] }} &nbsp; Uncategorized</p><p class="teks">{{ $a['ringkasan'] }}</p><a class="btn btn-light border" href="{{ route('artikel.show', $a['slug']) }}">Continue Reading</a></article>
@empty
<p>Artikel tidak ditemukan.</p>
@endforelse
</div><aside class="col-md-4"><form method="GET" action="{{ route('artikel') }}" class="input-group mb-4"><input class="form-control" name="q" value="{{ request('q') }}" placeholder="Search"><button class="btn btn-primary">Search</button></form><h3 class="h5 fw-bold">Recent Posts</h3>
@foreach($terbaru as $a)<p><a class="teks" href="{{ route('artikel.show', $a['slug']) }}">{{ $a['judul'] }}</a></p>@endforeach
<h3 class="h5 fw-bold mt-4">Recent Comments</h3><p class="teks">No comments to show.</p></aside></div></div>
@endsection
