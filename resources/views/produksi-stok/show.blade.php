@extends('layouts.admin')
@section('title', 'Detail Produksi')
@section('page-title', 'Detail Produksi')

@section('content')
<div class="mb-3">
    <a href="{{ route('produksi-stok.index') }}" class="btn btn-outline-secondary btn-sm">
        <i class="bi bi-arrow-left"></i> Kembali
    </a>
</div>

<div class="panel">
    <h5 class="fw-bold mb-4">Detail Produksi – {{ $produksi->tanggal->format('d/m/Y') }}</h5>
    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label">Tanggal</div>
                <div class="stat-value">{{ $produksi->tanggal->format('d/m/Y') }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label">Varian</div>
                <div class="stat-value">{{ $produksi->varian }}</div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label">Bahan Baku Masuk</div>
                <div class="stat-value">{{ number_format($produksi->bahan_baku_masuk_ton, 0) }} <span class="stat-unit">Ton</span></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label">Bahan Diproses</div>
                <div class="stat-value">{{ number_format($produksi->bahan_diproses_ton, 0) }} <span class="stat-unit">Ton</span></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label">Sisa Bahan Baku</div>
                <div class="stat-value">{{ number_format($produksi->sisa_bahan_baku_ton, 0) }} <span class="stat-unit">Ton</span></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label">Hasil Gula</div>
                <div class="stat-value">{{ number_format($produksi->hasil_gula_ton, 0) }} <span class="stat-unit">Ton</span></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label">Susut</div>
                <div class="stat-value">{{ number_format($produksi->susut_ton, 0) }} <span class="stat-unit">Ton</span></div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="stat-card">
                <div class="stat-label">Keterangan</div>
                <div class="stat-value">{{ $produksi->keterangan ?? '-' }}</div>
            </div>
        </div>
    </div>

    <h5 class="fw-bold mb-3">Riwayat Mutasi Stok</h5>
    <div class="table-responsive">
        <table class="table align-middle">
            <thead>
                <tr>
                    <th>TANGGAL</th>
                    <th>STATUS</th>
                    <th>JENIS</th>
                    <th class="text-end">JUMLAH</th>
                    <th>KETERANGAN</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mutasi as $m)
                <tr>
                    <td>{{ $m->tanggal->format('d/m/Y') }}</td>
                    <td>
                        @if($m->tipe == 'masuk')
                            <span class="status-pill status-terverifikasi">Masuk</span>
                        @elseif($m->tipe == 'keluar')
                            <span class="status-pill" style="background:#DBEAFE;color:#1E3A8A;">Keluar</span>
                        @elseif($m->tipe == 'susut')
                            <span class="status-pill status-gagal">Susut</span>
                        @elseif($m->tipe == 'produksi')
                            <span class="status-pill status-menunggu">Produksi</span>
                        @endif
                    </td>
                    <td>{{ $m->jenis_stok }}</td>
                    <td class="text-end">{{ number_format($m->jumlah_ton, 0) }} Ton</td>
                    <td>{{ $m->keterangan }}</td>
                </tr>
                @empty
                <tr><td colspan="5" class="text-center text-secondary py-4">Tidak ada riwayat mutasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection