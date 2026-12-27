@extends('layouts.admin')
@section('title', 'Kontak Mitra')
@section('page-title', 'Administrasi & Mitra')

@push('styles')
<style>
    .mitra-card { background:#EEF1FB; border-radius:8px; padding:14px 18px; display:flex; flex-wrap:wrap; justify-content:space-between; align-items:center; gap:12px; margin-bottom:10px; }
    .telp { background:#3F6B2D; color:#fff; border-radius:6px; padding:6px 10px; font-size:12px; font-weight:700; }
</style>
@endpush

@section('content')
@include('partials.administrasi-tabs')

<div class="panel">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-3">
        <div>
            <h5 class="mb-1 fw-bold">Kontak Mitra</h5>
            <small class="text-secondary">Koperasi pemasok dan buyer. Daftar ini dipilih saat mencatat PO Buyer.</small>
        </div>
        <a href="{{ route('mitra.create') }}" class="btn fw-bold" style="background:#DBEAFE;color:#1E3A8A">+ Tambah Kontak</a>
    </div>

    <form method="GET" class="d-flex flex-wrap gap-2 mb-3">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" style="width:240px" placeholder="Cari nama mitra" aria-label="Cari nama mitra">
        <select name="kelompok" class="form-select w-auto" onchange="this.form.submit()" aria-label="Filter jenis">
            <option value="">Semua Jenis (Pemasok, Buyer)</option>
            <option value="pemasok" @selected(request('kelompok') === 'pemasok')>Pemasok / Mitra Tani</option>
            <option value="buyer" @selected(request('kelompok') === 'buyer')>Buyer</option>
        </select>
        <button class="btn btn-outline-secondary">Cari</button>
    </form>

    @forelse($mitra as $m)
        <div class="mitra-card">
            <div>
                <div class="small"><b>{{ $m->label_jenis }}</b> &nbsp; {{ $m->alamat }}</div>
                <div class="fw-bold fs-5">{{ $m->nama_perusahaan }}</div>
                <div class="small">{{ $m->deskripsi }}</div>
            </div>
            <div class="d-flex align-items-center gap-3">
                @if($m->kontak)
                    <span class="telp"><i class="bi bi-telephone-fill"></i> {{ $m->kontak }}</span>
                    <button type="button" class="btn btn-light salin" data-no="{{ $m->kontak }}" aria-label="Salin nomor {{ $m->nama_perusahaan }}"><i class="bi bi-clipboard"></i></button>
                @endif
                <a href="{{ route('mitra.edit', $m) }}" class="btn btn-sm btn-light border" title="Edit" aria-label="Edit"><i class="bi bi-pencil"></i></a>
                <form action="{{ route('mitra.destroy', $m) }}" method="POST" class="d-inline"
                    data-pesan="Hapus kontak {{ $m->nama_perusahaan }}?" onsubmit="return confirm(this.dataset.pesan)">
                    @csrf @method('DELETE')
                    <button type="submit" class="btn btn-sm" style="border:1px solid #FECACA; color:#DC2626; background:#FEE2E2;" title="Hapus" aria-label="Hapus"><i class="bi bi-trash"></i></button>
                </form>
            </div>
        </div>
    @empty
        <p class="text-center text-secondary py-4">Belum ada kontak mitra. Klik "Tambah Kontak".</p>
    @endforelse

    {{ $mitra->links() }}
</div>
@endsection

@push('scripts')
<script>
    document.querySelectorAll('.salin').forEach((b) => b.addEventListener('click', () => {
        navigator.clipboard.writeText(b.dataset.no);
        b.innerHTML = '<i class="bi bi-check2"></i>';
        setTimeout(() => (b.innerHTML = '<i class="bi bi-clipboard"></i>'), 1200);
    }));
</script>
@endpush