@extends('layouts.admin')
@section('title', 'Edit Mitra')
@section('page-title', 'Edit Data Mitra')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('mitra.update', $mitra->id) }}" method="POST">
            @csrf
            @method('PUT')
            
            <div class="mb-3">
                <label class="form-label">Nama Perusahaan / Buyer <span class="text-danger">*</span></label>
                <input type="text" name="nama_perusahaan" class="form-control @error('nama_perusahaan') is-invalid @enderror" value="{{ old('nama_perusahaan', $mitra->nama_perusahaan) }}">
                @error('nama_perusahaan') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Jenis Mitra <span class="text-danger">*</span></label>
                <select name="jenis" class="form-select @error('jenis') is-invalid @enderror">
                    <option value="">-- Pilih Jenis Mitra --</option>
                    <option value="petani_nira" {{ old('jenis', $mitra->jenis) == 'petani_nira' ? 'selected' : '' }}>Petani Nira (Pemasok)</option>
                    <option value="pengepul" {{ old('jenis', $mitra->jenis) == 'pengepul' ? 'selected' : '' }}>Pengepul / Koperasi</option>
                    <option value="buyer" {{ old('jenis', $mitra->jenis) == 'buyer' ? 'selected' : '' }}>Buyer B2B / Ekspor</option>
                    <option value="supplier" {{ old('jenis', $mitra->jenis) == 'supplier' ? 'selected' : '' }}>Supplier Umum</option>
                </select>
                @error('jenis') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Kontak (No. HP / Email)</label>
                <input type="text" name="kontak" class="form-control @error('kontak') is-invalid @enderror" value="{{ old('kontak', $mitra->kontak) }}">
                @error('kontak') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Alamat</label>
                <textarea name="alamat" class="form-control @error('alamat') is-invalid @enderror" rows="3">{{ old('alamat', $mitra->alamat) }}</textarea>
                @error('alamat') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <button type="submit" class="btn btn-warning">Update Mitra</button>
            <a href="{{ route('mitra.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection