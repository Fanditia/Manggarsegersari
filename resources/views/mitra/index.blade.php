@extends('layouts.admin')
@section('title', 'Kontak Mitra')
@section('page-title', 'Kontak Mitra Utama')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h5>Daftar Mitra (Pemasok & Buyer)</h5>
    <a href="{{ route('mitra.create') }}" class="btn btn-warning btn-sm">+ Tambah Mitra</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama Perusahaan / Buyer</th>
                    <th>Jenis</th>
                    <th>Kontak</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mitra as $m)
                <tr>
                    <td>{{ $m->nama_perusahaan }}</td>
                    <td><span class="badge bg-info text-dark">{{ ucfirst(str_replace('_', ' ', $m->jenis)) }}</span></td>
                    <td>{{ $m->kontak }}</td>
                    <td>{{ Str::limit($m->alamat, 30) }}</td>
                    <td>
                        <a href="{{ route('mitra.edit', $m->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('mitra.destroy', $m->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus mitra ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center">Belum ada data mitra.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection