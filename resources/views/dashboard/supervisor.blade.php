@extends('layouts.admin')
@section('title', 'Dashboard Supervisor')
@section('page-title', 'Dashboard Supervisor')

@section('content')
@php $user = Auth::user(); @endphp

<div class="mb-4">
    <h5 class="fw-bold mb-1">Selamat Datang, {{ $user->name }} 👋</h5>
    <p class="text-muted mb-0">Ringkasan stok gula semut, arus kas harian, dan monitoring mitra penderes Cilongok.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <div class="text-muted small text-uppercase">Total PO Berjalan</div>
                <div class="fs-3 fw-bold text-warning mt-1">— Ton</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <div class="text-muted small text-uppercase">Target Kirim Berikutnya</div>
                <div class="fs-3 fw-bold text-danger mt-1">— Ton</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <div class="text-muted small text-uppercase">Bahan Masuk Hari Ini</div>
                <div class="fs-3 fw-bold text-success mt-1">— Kg</div>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <div class="text-muted small text-uppercase">Stok Gula Jadi</div>
                <div class="fs-3 fw-bold text-info mt-1">— Kg</div>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body text-center py-5">
        <i class="bi bi-speedometer2" style="font-size: 3rem; color: #6b7280;"></i>
        <h5 class="mt-3">Widget Dashboard Real-time</h5>
        <p class="text-muted mb-0">
            Widget statistik PO, jadwal pengiriman, dan verifikasi data akan dilengkapi
            pada <strong>Milestone 6 (Inggar)</strong>.
        </p>
    </div>
</div>
@endsection