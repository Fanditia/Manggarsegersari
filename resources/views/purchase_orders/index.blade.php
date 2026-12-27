@extends('layouts.admin')
@section('title', 'Pesanan & PO Buyer')
@section('page-title', 'Pesanan & PO Buyer')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-4">
    <div>
        <h5 class="mb-1 fw-bold">Pesanan & PO Buyer</h5>
        <small class="text-secondary">Kelola kontrak pesanan B2B ekspor dan lokal</small>
    </div>
    <a href="{{ route('purchase-orders.create') }}" class="btn-accent text-decoration-none d-inline-flex align-items-center">
        <i class="bi bi-plus-lg me-2"></i> Tambah PO Buyer Baru
    </a>
</div>

{{-- EKSPOR SECTION --}}
<div class="panel mb-4">
    <div class="d-flex align-items-center gap-2 mb-3">
        <i class="bi bi-globe" style="font-size: 20px; color: var(--mss-green);"></i>
        <h6 class="fw-bold mb-0">Ekspor (Mitra B2B Ekspor)</h6>
    </div>

    {{-- Summary Cards --}}
    @php
        $totalKomitmenEkspor = $ekspor->sum('total_target_ton');
        $siapMuatEkspor = $ekspor->sum('total_target_ton') - $ekspor->sum('shipped_ton');
    @endphp
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Total Komitmen</div>
                <div class="stat-value">{{ number_format($totalKomitmenEkspor, 1) }} <span class="stat-unit">Ton</span></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Siap di Muat</div>
                <div class="stat-value">{{ number_format($siapMuatEkspor, 1) }} <span class="stat-unit">Ton</span></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Standard</div>
                <div class="stat-value" style="font-size: 18px;">Organik SNI & EU</div>
            </div>
        </div>
    </div>

    {{-- Tabel Ekspor --}}
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Buyer / NO. Kontrak</th>
                    <th>Progress PO</th>
                    <th>Status Kirim</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ekspor as $po)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $po->buyer_name }}</div>
                        <small class="text-muted">{{ $po->contract_number }}</small>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="flex-grow-1" style="max-width: 120px;">
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-success" style="width: {{ $po->progress_percentage }}%"></div>
                                </div>
                            </div>
                            <small>{{ number_format($po->shipped_ton, 0) }}/{{ number_format($po->total_target_ton, 0) }} Ton</small>
                        </div>
                    </td>
                    <td>
                        <span class="status-pill {{ $po->status === 'Selesai' ? 'status-terverifikasi' : 'status-menunggu' }}">
                            {{ $po->status }}
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('purchase-orders.show', $po->id) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada kontrak ekspor.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3">
        <small class="text-muted">Total {{ $totalEksporAktif }} Kontrak Ekspor Aktif</small>
    </div>
</div>

{{-- LOKAL SECTION --}}
<div class="panel">
    <div class="d-flex align-items-center gap-2 mb-3">
        <i class="bi bi-geo-alt" style="font-size: 20px; color: var(--mss-green);"></i>
        <h6 class="fw-bold mb-0">Lokal</h6>
        <small class="text-muted ms-2">Distributor & Industri</small>
    </div>

    {{-- Summary Cards --}}
    @php
        $totalPasokanLokal = $lokal->sum('total_target_ton');
    @endphp
    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Total Pasokan Lokal</div>
                <div class="stat-value">{{ number_format($totalPasokanLokal, 1) }} <span class="stat-unit">Ton</span></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Siap di Muat</div>
                <div class="stat-value">{{ number_format($siapMuatEkspor, 1) }} <span class="stat-unit">Ton</span></div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Standard</div>
                <div class="stat-value" style="font-size: 18px;">Organik SNI & EU</div>
            </div>
        </div>
    </div>

    {{-- Tabel Lokal --}}
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Buyer / NO. Kontrak</th>
                    <th>Progress PO</th>
                    <th>Status Kirim</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($lokal as $po)
                <tr>
                    <td>
                        <div class="fw-semibold">{{ $po->buyer_name }}</div>
                        <small class="text-muted">{{ $po->contract_number }}</small>
                    </td>
                    <td>
                        <div class="d-flex align-items-center gap-2">
                            <div class="flex-grow-1" style="max-width: 120px;">
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-success" style="width: {{ $po->progress_percentage }}%"></div>
                                </div>
                            </div>
                            <small>{{ number_format($po->shipped_ton, 0) }}/{{ number_format($po->total_target_ton, 0) }} Ton</small>
                        </div>
                    </td>
                    <td>
                        <span class="status-pill {{ $po->status === 'Selesai' ? 'status-terverifikasi' : 'status-menunggu' }}">
                            {{ $po->status }}
                        </span>
                    </td>
                    <td class="text-center">
                        <a href="{{ route('purchase-orders.show', $po->id) }}" class="btn btn-sm btn-outline-secondary">
                            <i class="bi bi-eye"></i> Detail
                        </a>
                    </td>
                </tr>
                @empty
                <tr><td colspan="4" class="text-center text-secondary py-4">Belum ada pesanan lokal.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-3 d-flex justify-content-between align-items-center">
        <small class="text-muted">Total {{ $totalLokalAktif }} Pesanan Lokal</small>
        <button class="btn btn-sm btn-outline-primary">Buka Semua Pesanan</button>
    </div>
</div>
@endsection