@extends('layouts.admin')
@section('title', 'Rincian PO Buyer')
@section('page-title', 'Rincian PO Buyer')

@section('content')
<div class="mb-3">
    <a href="{{ route('purchase-orders.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali ke Daftar PO
    </a>
</div>

<div class="panel">
    <div class="d-flex justify-content-between align-items-start mb-4">
        <div>
            <h5 class="fw-bold mb-1">{{ $purchase_order->buyer_name }}</h5>
            <small class="text-muted">{{ $purchase_order->contract_number }} - {{ $purchase_order->category }}</small>
        </div>
        <span class="status-pill {{ $purchase_order->status === 'Selesai' ? 'status-terverifikasi' : 'status-menunggu' }}">
            Status: {{ $purchase_order->status }}
        </span>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Target Kirim</div>
                <div class="stat-value" style="font-size: 20px;">{{ $purchase_order->target_ship_date ? $purchase_order->target_ship_date->translatedFormat('l, d F Y') : '-' }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Jenis Gula</div>
                <div class="stat-value" style="font-size: 20px;">{{ $purchase_order->variant }}</div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="stat-card">
                <div class="stat-label">Alamat Pengiriman</div>
                <div class="stat-value" style="font-size: 14px;">{{ $purchase_order->address ?? '-' }}</div>
            </div>
        </div>
    </div>

    {{-- Progress Bar --}}
    <div class="mb-4">
        <div class="d-flex justify-content-between mb-2">
            <strong>Progress Pengiriman</strong>
            <span>{{ $purchase_order->progress_text }}</span>
        </div>
        <div class="progress" style="height: 12px;">
            <div class="progress-bar bg-success" style="width: {{ $purchase_order->progress_percentage }}%"></div>
        </div>
        @if($purchase_order->status === 'Selesai')
        <small class="text-success mt-2 d-block">Seluruh muatan ({{ number_format($purchase_order->total_target_ton, 0) }} Ton) telah terkirim.</small>
        @else
        <small class="text-muted mt-2 d-block">Masih dalam proses pengiriman.</small>
        @endif
    </div>

    @if($purchase_order->notes)
    <div class="mb-4">
        <h6 class="fw-bold">Catatan/Instruksi Pengiriman</h6>
        <p class="text-muted">{{ $purchase_order->notes }}</p>
    </div>
    @endif

    <div class="d-flex gap-2">
        <a href="{{ route('purchase-orders.edit', $purchase_order->id) }}" class="btn-accent text-decoration-none">
            <i class="bi bi-pencil"></i> Edit PO
        </a>
        <form action="{{ route('purchase-orders.destroy', $purchase_order->id) }}" method="POST"
              onsubmit="return confirm('PO {{ $purchase_order->contract_number }} milik {{ $purchase_order->buyer_name }} beserta riwayat pengirimannya akan dihapus. Tindakan ini tidak bisa dibatalkan. Apakah Anda yakin ingin menghapus data ini?')">
            @csrf @method('DELETE')
            <button type="submit" class="btn btn-outline-danger">
                <i class="bi bi-trash"></i> Hapus PO
            </button>
        </form>
    </div>
</div>
@endsection