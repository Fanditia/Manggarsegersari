@extends('layouts.admin')
@section('title', 'Beranda Pengoven')
@section('page-title', 'Beranda Pengoven')

@section('content')
@php $user = Auth::user(); @endphp

<div class="mb-4">
    <h5 class="fw-bold mb-1">Selamat Datang, {{ $user->name }} 👋</h5>
    <p class="text-muted mb-0">Anda masuk sebagai <strong>Pengoven</strong>. Ini ringkasan aktivitas pengovenan harian Anda.</p>
</div>

<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <div class="text-muted small text-uppercase">Hasil Oven Hari Ini</div>
                <div class="fs-3 fw-bold text-warning mt-1">— Kg</div>
                <small class="text-muted">Belum ada input hari ini</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <div class="text-muted small text-uppercase">Total Bulan Ini</div>
                <div class="fs-3 fw-bold text-success mt-1">— Kg</div>
                <small class="text-muted">Akumulasi hasil oven</small>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-body text-center">
                <div class="text-muted small text-uppercase">Status Verifikasi</div>
                <div class="fs-3 fw-bold text-info mt-1">—</div>
                <small class="text-muted">Menunggu review Supervisor</small>
            </div>
        </div>
    </div>
</div>

<div class="card shadow-sm">
    <div class="card-body text-center py-5">
        <i class="bi bi-fire" style="font-size: 3rem; color: #f59e0b;"></i>
        <h5 class="mt-3">Fitur Input Hasil Oven</h5>
        <p class="text-muted mb-0">
            Modul pencatatan hasil pengovenan harian sedang dalam pengembangan
            (<strong>Milestone 4 — Kayla</strong>).<br>
            Data yang diinput akan otomatis masuk stok gudang setelah diverifikasi Supervisor.
        </p>
    </div>
</div>
@endsection