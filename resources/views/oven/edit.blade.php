@extends('layouts.admin')
@section('title', 'Edit Hasil Oven')
@section('page-title', 'Edit Hasil Oven')

@section('content')
<div class="panel">
    <h5 class="fw-bold mb-1">Edit Hasil Oven</h5>
    <p class="text-muted small mb-4">Ubah data hasil oven yang sudah ditambahkan</p>

    <form action="{{ route('oven-results.update', $oven->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Tanggal</label>
                <input type="date" name="tanggal" value="{{ $oven->tanggal->format('Y-m-d') }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Waktu</label>
                <div class="input-group">
                    <input type="time" name="waktu" value="{{ \Carbon\Carbon::parse($oven->waktu)->format('H:i') }}" class="form-control" required>
                    <span class="input-group-text">WIB</span>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Varian</label>
                <input type="text" name="varian" value="{{ $oven->varian }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Hasil Oven</label>
                <div class="input-group">
                    <input type="number" name="hasil_oven_ton" value="{{ $oven->hasil_oven_ton }}" step="0.01" class="form-control" required>
                    <span class="input-group-text">Ton</span>
                </div>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Operator</label>
                <input type="text" name="operator" value="{{ $oven->operator }}" class="form-control" required>
            </div>
            <div class="col-md-6">
                <label class="form-label small fw-semibold">Keterangan</label>
                <input type="text" name="keterangan" value="{{ $oven->keterangan }}" class="form-control" placeholder="Masukkan keterangan (opsional)">
            </div>
        </div>
        <div class="d-flex justify-content-end gap-2 mt-4 pt-3 border-top">
            <a href="{{ route('pengoven.home') }}" class="btn btn-outline-secondary">Batal</a>
            <button type="submit" class="btn btn-accent"><i class="bi bi-check-lg"></i> Kirim Ulang</button>
        </div>
    </form>
</div>
@endsection