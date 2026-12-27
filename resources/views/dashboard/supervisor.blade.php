@extends('layouts.admin')
@section('title', 'Beranda Supervisor')
@section('page-title', 'Beranda')

@push('styles')
<style>
    .welcome-card {
        background: #dcebea;
        border: 1px solid #c6dcda;
        border-radius: 16px;
        padding: 24px 28px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 16px;
        margin-bottom: 22px;
    }

    .welcome-card h2 {
        font-size: 22px;
        font-weight: 800;
        margin: 0 0 6px;
        color: #0f172a;
    }

    .welcome-card p {
        font-size: 13px;
        color: #475569;
        margin: 0;
        max-width: 540px;
    }

    .stat-meta-row {
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 8px;
        font-size: 11px;
        white-space: nowrap;
    }

    .jadwal-title {
        font-size: 20px;
        font-weight: 800;
        color: #0f172a;
        margin: 10px 0 26px;
        line-height: 1.2;
        white-space: nowrap;
    }

    .jadwal-meta {
        display: flex;
        justify-content: space-between;
        align-items: flex-end;
        gap: 10px;
        font-size: 11px;
        line-height: 1.3;
    }

    .btn-catatan-pill {
        background: #f8fafc;
        border: 1px solid #cbd5e1;
        color: #0f172a;
        border-radius: 999px;
        padding: 9px 18px;
        font-size: 13px;
        font-weight: 600;
        white-space: nowrap;
    }

    .btn-catatan-pill:hover {
        background: #ffffff;
        border-color: #94a3b8;
    }

    .stat-card {
        background: #fff;
        border-radius: 14px;
        padding: 18px 20px;
        border: 1px solid #e2e8f0;
        height: 100%;
    }

    .stat-label {
        font-size: 11px;
        font-weight: 700;
        color: #334155;
        text-transform: uppercase;
        letter-spacing: .03em;
        margin-bottom: 10px;
    }

    .stat-value {
        font-size: 28px;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.1;
    }

    .stat-value span {
        font-size: 12px;
        font-weight: 600;
        color: #64748b;
    }

    .progress-bar-wrap {
        height: 6px;
        background: #e2e8f0;
        border-radius: 999px;
        margin: 12px 0 8px;
        overflow: hidden;
    }

    .progress-bar-fill {
        height: 100%;
        background: #00703c;
        border-radius: 999px;
    }

    .panel-card {
        background: #fff;
        border-radius: 14px;
        padding: 20px 22px;
        border: 1px solid #e2e8f0;
    }

    .search-pill {
        background: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 10px;
        overflow: hidden;
    }

    .search-pill .input-group-text,
    .search-pill .form-control {
        background: transparent;
        border: 0;
        box-shadow: none;
    }

    .filter-tabs .btn {
        font-size: 12px;
        font-weight: 600;
        border-radius: 8px;
        padding: 6px 14px;
        border-color: #e2e8f0;
        background: #f8fafc;
        color: #334155;
    }

    .filter-tabs .btn.active {
        background-color: #e2e8f0;
        border-color: #cbd5e1;
        color: #0f172a;
    }

    .po-table thead th {
        font-size: 11px;
        font-weight: 700;
        color: #334155;
        border-bottom-width: 1px;
        white-space: nowrap;
    }

    .po-table tbody td {
        padding-top: 14px;
        padding-bottom: 14px;
    }

    .badge-intl {
        background: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        font-size: 10px;
        font-weight: 700;
        padding: 2px 7px;
        border-radius: 6px;
        vertical-align: middle;
    }

    .btn-detail-pill {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
        border: 1px solid #cbd5e1;
        background: #fff;
        color: #0f172a;
        border-radius: 999px;
        padding: 5px 12px;
        font-size: 12px;
        font-weight: 600;
    }

    .btn-detail-pill:hover {
        background: #f8fafc;
    }

    .alert-cek {
        background: #ffedd5;
        border: 1px solid #fed7aa;
        color: #7c2d12;
        border-radius: 10px;
        padding: 12px 14px;
        font-size: 12px;
        margin: 14px 0;
    }

    .verif-card {
        border: 1px solid #e2e8f0;
        background: #ffffff;
        border-radius: 12px;
        padding: 14px 16px;
        margin-bottom: 12px;
    }

    .btn-verif-gold {
        background: #f5b932;
        border: 1px solid #eab308;
        color: #0f172a;
        font-weight: 700;
        font-size: 12px;
        border-radius: 8px;
        padding: 8px 12px;
    }

    .btn-verif-gold:hover {
        background: #eab308;
        color: #0f172a;
    }

    .verif-status-approved {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 6px;
        color: #15803d;
        font-size: 12px;
        font-weight: 700;
        margin-top: 8px;
    }

    .verif-status-revised {
        display: flex;
        justify-content: flex-end;
        align-items: center;
        gap: 6px;
        color: #b45309;
        font-size: 12px;
        font-weight: 700;
        margin-top: 8px;
    }

    .timbangan-box {
        background: #fffbeb;
        border: 1px solid #fde68a;
        border-radius: 10px;
        padding: 12px 14px;
    }


</style>
@endpush

@section('content')
@php
$poTarget = (float) ($ringkasan['po_target'] ?? 0);
$poTerkirim = (float) ($ringkasan['po_terkirim'] ?? 0);
$persenPo = $poTarget > 0 ? min(100, round(($poTerkirim / $poTarget) * 100)) : 0;
$statusAktif = $status ?? 'semua';
$kataCari = $search ?? '';
$belumDicek = collect($verifikasiList ?? [])->whereNull('status')->where('verified', false)->count();
$jumlahPerluCek = $ringkasan['perlu_cek'] ?? $belumDicek;
@endphp
    <div class="welcome-card">
        <div>
            <h2>Selamat Datang</h2>
            <p>Ringkasan stok gula semut, arus kas harian, dan monitoring mitra penderes Cilongok.</p>
        </div>
        <a href="{{ route('transaksi-keuangan.index') }}" class="btn-catatan-pill text-decoration-none">
            <i class="bi bi-file-text me-1"></i> Catatan Transaksi
        </a>
    </div>

<div class="row g-3 mb-4">
    <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-label">PO Berjalan (B2B/EKSPOR)</div>
                <div class="stat-value">
                    {{ number_format($poTarget, 1, ',', '.') }}
                    <span>Ton Target</span>
                </div>
                <div class="progress-bar-wrap">
                    <div class="progress-bar-fill" style="width: {{ $persenPo }}%"></div>
                </div>
                <div class="stat-meta-row text-muted">
                    <span class="text-success fw-semibold">&bull; Terkirim: {{ $ringkasan['po_terkirim'] ?? 0 }} Ton</span>
                    <span>Sisa PO: {{ $ringkasan['po_sisa'] ?? 0 }} Ton</span>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-label">Jadwal Pengiriman Terdekat</div>
                <div class="jadwal-title">{{ $ringkasan['jadwal_terdekat'] ?? '-' }}</div>
                <div class="jadwal-meta">
                    <span class="text-muted">{{ $ringkasan['buyer_terdekat'] ?? '-' }}</span>
                    <strong class="text-dark text-end" style="white-space: nowrap;">Vol: {{ $ringkasan['vol_terdekat'] ?? '-' }}</strong>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-label">Bahan Masuk Hari Ini</div>
                <div class="stat-value">
                    {{ number_format((float) ($ringkasan['bahan_masuk'] ?? 0), 1, ',', '.') }}
                    <span>Ton</span>
                </div>
                <div class="small text-success mt-2">Nira diterima hari ini</div>
                <div class="small fw-bold text-dark mt-2">Koperasi Berkah Manggar Satria</div>
            </div>
        </div>
        <div class="col-md-6 col-xl-3">
            <div class="stat-card">
                <div class="stat-label">Produksi Hari Ini</div>
                <div class="row g-2 mt-1 align-items-center">
                    <div class="col-6 border-end pe-2">
                        <div class="fs-4 fw-bold text-dark">
                            {{ number_format((float) ($ringkasan['produksi_jadi'] ?? 0), 1, ',', '.') }}
                            <span class="fs-6 fw-normal text-secondary">Ton</span>
                        </div>
                        <div class="small text-muted">Gula semut jadi</div>
                    </div>
                    <div class="col-6 ps-3">
                        <div class="fs-4 fw-bold text-dark">
                            {{ number_format((float) ($ringkasan['produksi_proses'] ?? 0), 1, ',', '.') }}
                            <span class="fs-6 fw-normal text-secondary">Ton</span>
                        </div>
                        <div class="small text-muted">Masih dalam proses</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

<div class="row g-4 align-items-start">
        <div class="col-lg-8">
            <div class="panel-card">
                <h5 class="fw-bold mb-3 text-dark">Daftar Pesanan (PO) &amp; Pengiriman</h5>

                <form method="GET" action="{{ route('supervisor.dashboard') }}" class="row g-2 mb-3 align-items-center">
                    <input type="hidden" name="status" value="{{ $statusAktif }}">
                    <div class="col-md-5">
                        <div class="input-group search-pill">
                            <span class="input-group-text text-secondary"><i class="bi bi-search"></i></span>
                            <input type="text" name="search" value="{{ $kataCari }}" class="form-control form-control-sm" placeholder="Search">
                        </div>
                    </div>
                    <div class="col-md-7 d-flex gap-2 flex-wrap filter-tabs">
                        <a href="{{ route('supervisor.dashboard', ['status' => 'semua', 'search' => $kataCari]) }}" class="btn btn-sm {{ $statusAktif === 'semua' ? 'active' : '' }}">Semua</a>
                        <a href="{{ route('supervisor.dashboard', ['status' => 'proses', 'search' => $kataCari]) }}" class="btn btn-sm {{ $statusAktif === 'proses' ? 'active' : '' }}">Dalam Proses</a>
                        <a href="{{ route('supervisor.dashboard', ['status' => 'menunggu', 'search' => $kataCari]) }}" class="btn btn-sm {{ $statusAktif === 'menunggu' ? 'active' : '' }}">Menunggu Stok</a>
                    </div>
                </form>

                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0 small po-table">
                        <thead>
                            <tr>
                                <th>Nama Perusahaan / Buyer</th>
                                <th>Total PO</th>
                                <th>Terkirim</th>
                                <th>Target Kirim</th>
                                <th class="text-end">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($daftarPo ?? [] as $po)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2 flex-wrap">
                                            <span class="fw-bold text-dark">{{ $po['nama'] ?? '-' }}</span>
                                            @if(!empty($po['tag']))
                                                <span class="badge-intl">{{ $po['tag'] }}</span>
                                            @endif
                                        </div>
                                        <div class="text-muted mt-1" style="font-size: 11px;">{{ $po['kode'] ?? '-' }}</div>
                                    </td>
                                    <td class="fw-medium text-dark">{{ $po['total'] ?? '-' }}</td>
                                    <td class="fw-medium text-dark">{{ $po['terkirim'] ?? '-' }}</td>
                                    <td class="text-dark">{{ $po['target'] ?? '-' }}</td>
                                    <td class="text-end">
                                        <a href="{{ route('purchase-orders.show', $po['id']) }}" class="btn-detail-pill text-decoration-none d-inline-block">
                                            <i class="bi bi-eye me-1"></i> Detail
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-muted py-4">Tidak ada data pesanan.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="panel-card">
                <div class="d-flex justify-content-between align-items-start gap-2">
                    <div>
                        <h5 class="fw-bold mb-1 text-dark">Verifikasi Data</h5>
                        <div class="small text-muted">Pemeriksaan data agar tidak terjadi kesalahan data</div>
                    </div>
                    <i class="bi bi-shield-check fs-5 text-secondary"></i>
                </div>

                <div class="alert-cek">
                    <div class="fw-bold mb-1">
                        <i class="bi bi-exclamation-triangle me-1"></i>
                        {{ max(0, (int) $jumlahPerluCek) }} Input baru perlu check
                    </div>
                    Periksa kesesuaian Timbangan &amp; Oven sebelum masuk stok gudang.
                </div>

            @forelse($verifikasiList ?? [] as $item)
                @php
                    $statusVerif = $item['status'] ?? (!empty($item['verified']) ? 'approved' : null);
                    $supervisorName = $item['verified_by'] ?? (Auth::user()->name ?? 'Supervisor');
                @endphp
                <div class="verif-card">
                    <div class="d-flex justify-content-between small fw-semibold text-secondary">
                        <span>{{ $item['judul'] ?? '-' }}</span>
                        <span>{{ $item['waktu'] ?? '-' }}</span>
                    </div>
                    <div class="fw-bold text-dark fs-6 mt-1">
                        {{ $item['jumlah'] ?? 0 }} {{ $item['satuan'] ?? '' }} {{ $item['produk'] ?? '' }}
                    </div>
                    
                    @if($statusVerif === 'approved')
                        <div class="small text-muted mb-2">Disetujui {{ $supervisorName }}</div>
                        <div class="verif-status-approved">
                            <i class="bi bi-patch-check-fill"></i> Diverifikasi
                        </div>
                    @elseif($statusVerif === 'revised')
                        <div class="small text-muted mb-2">Revisi oleh {{ $supervisorName }}</div>
                        <div class="verif-status-revised">
                            <i class="bi bi-exclamation-circle-fill"></i> Dilaporkan Revisi
                        </div>
                    @else
                        <div class="small text-muted mb-3">Operator: {{ $item['operator'] ?? '-' }}</div>
                        <button type="button" class="btn btn-verif-gold w-100" onclick='bukaModalVerifikasi(@json($item))'>
                            <i class="bi bi-check2 me-1"></i> Verifikasi Data
                        </button>
                    @endif
                </div>
            @empty
                <div class="text-center text-muted small py-3">Antrean verifikasi kosong.</div>
            @endforelse
            </div>
        </div>
    </div>

    <div class="modal fade" id="modalVerifikasi" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <div>
                        <h5 class="modal-title fw-bold mb-0"><i class="bi bi-check2-circle me-1"></i> Verifikasi Data</h5>
                        <small class="text-muted">Konfirmasi hasil timbangan pekerja untuk stok gudang</small>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                </div>

                <form id="formVerifikasi" method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row g-2 small mb-3">
                            <div class="col-6">
                                <div class="text-muted">ID / Input Data</div>
                                <div class="fw-semibold" id="mJudul">-</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted">Waktu Input</div>
                                <div class="fw-semibold" id="mWaktu">-</div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted">Operator</div>
                                <div class="fw-semibold" id="mOperator">-</div>
                                <div class="text-muted" id="mJabatan"></div>
                            </div>
                            <div class="col-6">
                                <div class="text-muted">Produk</div>
                                <div class="fw-semibold" id="mProduk">-</div>
                            </div>
                        </div>

                        <div class="timbangan-box mb-3">
                            <div class="small fw-bold text-secondary">JUMLAH TIMBANGAN FISIK</div>
                            <span class="fs-4 fw-bold text-dark" id="mJumlah">-</span>
                            <span class="small fw-bold text-warning-emphasis ms-1" id="mSatuan"></span>
                        </div>

                        <label for="catatanVerifikasi" class="form-label small fw-semibold">Catatan (Opsional)</label>
                        <textarea id="catatanVerifikasi" name="catatan" rows="3" maxlength="250" class="form-control form-control-sm" placeholder="Tambahkan catatan jika ada selisih timbangan..."></textarea>
                    </div>

                    <div class="modal-footer justify-content-between">
                        <button type="submit" id="btnRevisi" class="btn btn-outline-secondary btn-sm">
                            Laporkan Selisih / Revisi
                        </button>
                        <button type="submit" id="btnSetuju" class="btn btn-verif-gold btn-sm px-3">
                            <i class="bi bi-check-lg me-1"></i> Setujui &amp; Simpan ke Stok
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const modalEl = document.getElementById('modalVerifikasi');
    const bsModal = modalEl ? new bootstrap.Modal(modalEl) : null;
    const baseVerifikasiUrl = "{{ url('/verifikasi') }}";

    function bukaModalVerifikasi(item) {
        if (!item || !bsModal) return;

        document.getElementById('mJudul').textContent = item.judul ?? '-';
        document.getElementById('mWaktu').textContent = item.waktu_detail ?? item.waktu ?? '-';
        document.getElementById('mOperator').textContent = item.operator ?? '-';
        document.getElementById('mJabatan').textContent = item.jabatan ?? '';
        document.getElementById('mProduk').textContent = item.produk ?? '-';
        document.getElementById('mJumlah').textContent = item.jumlah ?? '-';

        const satuan = (item.satuan ?? '').toUpperCase();
        document.getElementById('mSatuan').textContent = satuan ? `${satuan} GULA KERING` : '';

        document.getElementById('catatanVerifikasi').value = '';
        document.getElementById('btnRevisi').formAction = `${baseVerifikasiUrl}/${item.id}/revisi`;
        document.getElementById('btnSetuju').formAction = `${baseVerifikasiUrl}/${item.id}`;

        bsModal.show();
    }

</script>
@endpush