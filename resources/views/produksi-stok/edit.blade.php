@extends('layouts.admin')
@section('title', 'Edit Produksi')
@section('page-title', 'Edit Produksi')

@section('content')
<div class="mb-3">
    <a href="{{ route('produksi-stok.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="panel">
    <h5 class="fw-bold mb-4">Edit Data Produksi</h5>
    <form action="{{ route('produksi-stok.update', $produksi->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                <input type="date" name="tanggal" value="{{ $produksi->tanggal->format('Y-m-d') }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Varian <span class="text-danger">*</span></label>
                <input type="text" name="varian" value="{{ $produksi->varian }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Bahan Baku Masuk (Ton) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" min="0" name="bahan_baku_masuk_ton" value="{{ $produksi->bahan_baku_masuk_ton }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Bahan Diproses (Ton) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" min="0" name="bahan_diproses_ton" id="edit_diproses" value="{{ $produksi->bahan_diproses_ton }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Hasil Gula Semut (Ton) <span class="text-danger">*</span></label>
                <input type="number" step="0.01" min="0" name="hasil_gula_ton" id="edit_hasil" value="{{ $produksi->hasil_gula_ton }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label">Susut (Ton, otomatis)</label>
                <input type="number" id="edit_susut" value="{{ $produksi->susut_ton }}" readonly class="form-control bg-light">
                <small class="text-muted">* Dihitung otomatis (Diproses - Hasil)</small>
            </div>
            <div class="col-12">
                <label class="form-label">Keterangan</label>
                <input type="text" name="keterangan" value="{{ $produksi->keterangan }}" maxlength="500" class="form-control" placeholder="Opsional">
            </div>
        </div>
        <div class="mt-4 d-flex gap-2">
            <button type="submit" class="btn-accent">Simpan Perubahan</button>
            <a href="{{ route('produksi-stok.index') }}" class="btn btn-light">Batal</a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
const editDiproses = document.getElementById('edit_diproses');
const editHasil = document.getElementById('edit_hasil');
const editSusut = document.getElementById('edit_susut');
function hitungSusutEdit() {
    const v = (parseFloat(editDiproses.value) || 0) - (parseFloat(editHasil.value) || 0);
    editSusut.value = v > 0 ? v : 0;
}
editDiproses.addEventListener('input', hitungSusutEdit);
editHasil.addEventListener('input', hitungSusutEdit);
</script>
@endpush