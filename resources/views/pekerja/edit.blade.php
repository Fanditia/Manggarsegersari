@extends('layouts.admin')
@section('title', 'Edit Pekerja')
@section('page-title', 'Edit Data Pekerja')

@section('content')
<div class="card shadow-sm">
    <div class="card-body">
        <form action="{{ route('pekerja.update', $pekerja->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label class="form-label">Nama Pekerja <span class="text-danger">*</span></label>
                <input type="text" name="nama" class="form-control @error('nama') is-invalid @enderror" value="{{ old('nama', $pekerja->nama) }}" required>
                @error('nama') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Divisi <span class="text-danger">*</span></label>
                <select name="divisi" class="form-select @error('divisi') is-invalid @enderror" required>
                    <option value="">-- Pilih Divisi --</option>
                    <option value="Dapur" {{ old('divisi', $pekerja->divisi) == 'Dapur' ? 'selected' : '' }}>Dapur Pemasak</option>
                    <option value="Oven" {{ old('divisi', $pekerja->divisi) == 'Oven' ? 'selected' : '' }}>Operator Oven</option>
                    <option value="Mixing" {{ old('divisi', $pekerja->divisi) == 'Mixing' ? 'selected' : '' }}>Mixing</option>
                    <option value="Packing" {{ old('divisi', $pekerja->divisi) == 'Packing' ? 'selected' : '' }}>Packing</option>
                    <option value="Muat" {{ old('divisi', $pekerja->divisi) == 'Muat' ? 'selected' : '' }}>Muat</option>
                </select>
                @error('divisi') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3">
                <label class="form-label">Tarif Upah (Rp/Kg) <span class="text-danger">*</span></label>
                <input type="number" name="tarif_upah" class="form-control @error('tarif_upah') is-invalid @enderror" value="{{ old('tarif_upah', $pekerja->tarif_upah) }}" required>
                @error('tarif_upah') <div class="invalid-feedback">{{ $message }}</div> @enderror
            </div>

            <div class="mb-3 form-check">
                <input type="hidden" name="aktif" value="0">
                <input type="checkbox" name="aktif" class="form-check-input" id="aktif" value="1" {{ old('aktif', $pekerja->aktif) ? 'checked' : '' }}>
                <label class="form-check-label" for="aktif">Pekerja Aktif</label>
            </div>

            <button type="submit" class="btn btn-warning">Update Pekerja</button>
            <a href="{{ route('pekerja.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</div>
@endsection