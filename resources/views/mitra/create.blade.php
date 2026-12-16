@extends('layouts.admin')
@section('title', 'Tambah Mitra')
@section('page-title', 'Tambah Mitra Baru')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('mitra.store') }}" method="POST">
            @csrf
            
            <div class="mb-3">
                <label class="form-label">Nama Perusahaan / Buyer <span class="text-danger">*</span></label>
                <input type="text" name="nama_perusahaan" class="form-control @error('nama_perusahaan') is-invalid @enderror" value="{{ old('nama_perusahaan') }}" placeholder="Contoh: PT Coco Sugar Indonesia">
                @error('nama_perusahaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Mitra <span class="text-danger">*</span></label>
                <select name="jenis" class="form-select @error('jenis') is-invalid @enderror">
                    <option value="">-- Pilih Jenis Mitra --</option>
                    <option value="petani_nira" {{ old('jenis') == 'petani_nira' ? 'selected' : '' }}>Petani Nira (Pemasok)</option>
                    <option value="pengepul" {{ old('jenis') == 'pengepul' ? 'selected' : '' }}>Pengepul / Koperasi</option>
                    <option value="buyer" {{ old('jenis') == 'buyer' ? 'selected' : '' }}>Buyer B2B / Ekspor</option>
                    <option value="supplier" {{ old('jenis') == 'supplier' ? 'selected' : '' }}>Supplier Umum</option>
                </select>
                @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kontak (No. HP / Email)</label>
                <input type="text" name="kontak" class="form-control @error('kontak') is-invalid @enderror" value="{{ old('kontak') }}" placeholder="Contoh: 0812-3456-7890">
                @error('kontak') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3" placeholder="Alamat lengkap mitra...">{{ old('alamat') }}</textarea>
                @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-warning">Simpan Mitra</button>
            <a href="{{ route('mitra.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection