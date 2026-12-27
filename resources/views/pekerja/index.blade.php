@extends('layouts.admin')
@section('title', 'Data Pekerja')
@section('page-title', 'Administrasi & Mitra')

@section('content')
@php $label = ['Dapur' => 'Dapur Pemasak', 'Oven' => 'Operator Oven']; @endphp
@include('partials.administrasi-tabs')

<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h5 class="mb-1 fw-bold">Data Pekerja</h5>
        <small class="text-secondary">Daftar pekerja pabrik, divisi, dan tarif upah borongan per kg. Dipakai di form Output Pekerja dan Hasil Oven.</small>
        <div class="mt-1"><a href="{{ route('output-pekerja.index') }}">&larr; Kembali ke Gaji Pekerja &amp; Kas Operasional</a></div>
    </div>
    <a href="{{ route('pekerja.create') }}" class="btn-accent text-decoration-none d-inline-flex align-items-center">+ Tambah Pekerja</a>
</div>

<div class="panel p-0 overflow-hidden">
    <form method="GET" class="d-flex flex-wrap gap-2 p-3">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="width:240px" placeholder="Cari nama pekerja" aria-label="Cari nama pekerja">
        <select name="divisi" class="form-select w-auto" onchange="this.form.submit()" aria-label="Filter divisi">
            <option value="">Semua Divisi</option>
            @foreach(\App\Models\Pekerja::DIVISI as $d)
                <option value="{{ $d }}" @selected(request('divisi') === $d)>{{ $label[$d] ?? $d }}</option>
            @endforeach
        </select>
        <button class="btn btn-outline-secondary">Cari</button>
    </form>

    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>NAMA PEKERJA</th><th>DIVISI / AREA KERJA</th><th class="text-end">TARIF UPAH (RP/KG)</th><th>STATUS</th><th>AKSI</th></tr></thead>
            <tbody>
                @forelse($pekerja as $p)
                    <tr>
                        <td class="fw-semibold">{{ $p->nama }}</td>
                        <td><span class="badge text-bg-light">{{ $p->divisi_label }}</span></td>
                        <td class="text-end">Rp {{ number_format($p->tarif_upah, 0, ',', '.') }}</td>
                        <td><span class="status-pill {{ $p->aktif ? 'status-terverifikasi' : 'status-menunggu' }}">{{ $p->aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <div class="d-inline-flex gap-1">
                                <a href="{{ route('pekerja.edit', $p) }}" class="btn btn-sm btn-light border" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                                <form action="{{ route('pekerja.destroy', $p) }}" method="POST" class="d-inline"
                                    data-pesan="Hapus pekerja {{ $p->nama }}? Pekerja yang sudah punya catatan output tidak dapat dihapus."
                                    onsubmit="return confirm(this.dataset.pesan)">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="btn btn-sm" style="border:1px solid #FECACA; color:#DC2626; background:#FEE2E2;" title="Hapus" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-center text-secondary py-4">Belum ada data pekerja.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="p-3">{{ $pekerja->links() }}</div>
</div>
@endsection