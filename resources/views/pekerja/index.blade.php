@extends('layouts.admin')
@section('title', 'Data Pekerja')
@section('page-title', 'Rekap Gaji & Output Pekerja')

@section('content')
<div class="d-flex justify-content-between mb-3">
    <h5>Master Data Pekerja Pabrik</h5>
    <a href="{{ route('pekerja.create') }}" class="btn btn-warning btn-sm">+ Tambah Pekerja</a>
</div>

<div class="card shadow-sm">
    <div class="card-body">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>Nama Pekerja</th>
                    <th>Divisi / Area Kerja</th>
                    <th>Tarif Upah (Rp/Kg)</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($pekerja as $p)
                <tr>
                    <td>{{ $p->nama }}</td>
                    <td><span class="badge bg-secondary">{{ $p->divisi }}</span></td>
                    <td>Rp {{ number_format($p->tarif_upah, 0, ',', '.') }}</td>
                    <td><span class="badge bg-success">Aktif</span></td>
                    <td>
                        <a href="{{ route('pekerja.edit', $p->id) }}" class="btn btn-sm btn-primary">Edit</a>
                        <form action="{{ route('pekerja.destroy', $p->id) }}" method="POST" class="d-inline">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('Hapus pekerja ini?')">Hapus</button>
                        </form>
                    </td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center">Belum ada data pekerja.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection