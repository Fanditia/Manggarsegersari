@extends('layouts.admin')
@section('title', 'Data Produk')
@section('page-title', 'Manajemen Produk')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h4>Daftar Produk</h4>
    <a href="{{ route('produk.create') }}" class="btn btn-warning">+ Tambah Produk</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover">
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Deskripsi</th>
                    <th>Harga</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($produk as $p)
                <tr>
                    <td>{{ $p->nama_produk }}</td>
                    <td>{{ Str::limit($p->deskripsi, 50) }}</td>
                    <td>Rp {{ number_format($p->harga, 0, ',', '.') }}</td>
                    <td>
                        <span class="badge {{ $p->status_tersedia == 'tersedia' ? 'bg-success' : 'bg-danger' }}">
                            {{ ucfirst($p->status_tersedia) }}
                        </span>
                    </td>
                    <td>
                        <a href="{{ route('produk.edit', $p->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('produk.destroy', $p->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center">Belum ada data produk.</td></tr>
                @endforelse
            </tbody>
        </table>
        {{ $produk->links() }}
    </div>
</div>
@endsection