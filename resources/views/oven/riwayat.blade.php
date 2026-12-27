@extends('layouts.admin')
@section('title', 'Riwayat Input Hasil Oven')
@section('page-title', 'Riwayat Input Hasil Oven')

@section('content')
<!-- Search & Filter Bulan -->
<div class="panel mb-4">
    <form method="GET" action="{{ route('oven.riwayat') }}" class="row g-3 align-items-end">
        <div class="col-md-8">
            <label class="form-label small fw-semibold">Pencarian</label>
            <div class="input-group">
                <span class="input-group-text"><i class="bi bi-search"></i></span>
                <input type="text" id="searchInput" name="search" value="{{ request('search') }}" class="form-control" placeholder="Cari varian, operator, atau keterangan">
            </div>
        </div>
        <div class="col-md-4">
            <label class="form-label small fw-semibold">Bulan</label>
            <div class="input-group">
                <a href="{{ route('oven.riwayat', ['bulan' => $filterBulan == 1 ? 12 : $filterBulan - 1, 'tahun' => $filterBulan == 1 ? $filterTahun - 1 : $filterTahun, 'search' => request('search')]) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-chevron-left"></i>
                </a>
                <input type="month" value="{{ $filterTahun }}-{{ str_pad($filterBulan, 2, '0', STR_PAD_LEFT) }}" class="form-control" onchange="applyBulan(this.value)">
                <a href="{{ route('oven.riwayat', ['bulan' => $filterBulan == 12 ? 1 : $filterBulan + 1, 'tahun' => $filterBulan == 12 ? $filterTahun + 1 : $filterTahun, 'search' => request('search')]) }}" class="btn btn-outline-secondary">
                    <i class="bi bi-chevron-right"></i>
                </a>
            </div>
        </div>
    </form>
</div>

<!-- Tabel Arsip -->
<div class="panel">
    <h5 class="fw-bold mb-3">Arsip Riwayat Pengovenan</h5>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Waktu</th>
                    <th>Varian Produk</th>
                    <th class="text-end">Hasil Oven (Ton)</th>
                    <th>Operator</th>
                    <th>Keterangan</th>
                    <th class="text-center">Status</th>
                    <th class="text-center">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($ovens as $oven)
                <tr>
                    <td>{{ $oven->tanggal->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($oven->waktu)->format('H.i') }} WIB</td>
                    <td>{{ $oven->varian }}</td>
                    <td class="text-end">{{ number_format($oven->hasil_oven_ton, 0) }} Ton</td>
                    <td>{{ $oven->operator }}</td>
                    <td>{{ $oven->keterangan }}</td>
                    <td class="text-center">
                        @if($oven->status === 'terverifikasi')
                            <span class="status-pill status-terverifikasi">Terverifikasi</span>
                        @elseif($oven->status === 'ditolak')
                            <span class="status-pill status-gagal">Ditolak</span>
                        @else
                            <span class="status-pill status-menunggu">Menunggu</span>
                        @endif
                    </td>
                    <td class="text-center">
                        <button class="btn-detail-outline"
                            onclick="showDetail('{{ $oven->tanggal->format('d/m/Y') }}', '{{ \Carbon\Carbon::parse($oven->waktu)->format('H.i') }}', '{{ addslashes($oven->varian) }}', '{{ $oven->hasil_oven_ton }}', '{{ addslashes($oven->operator) }}', '{{ addslashes($oven->keterangan ?? '') }}', '{{ $oven->status }}')">
                            <i class="bi bi-eye"></i> Detail
                        </button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-4 text-muted">Tidak ada data riwayat.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
        <small class="text-muted">Menampilkan {{ $ovens->count() }} dari {{ $ovens->total() }} data hasil oven</small>
        {{ $ovens->appends(request()->query())->links('partials.pagination') }}
    </div>
</div>

<!-- Modal Detail -->
<div class="modal fade" id="modalDetail" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title fw-bold">Detail Riwayat Hasil Oven</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Tanggal</label>
                        <input type="text" id="detailTanggal" readonly class="form-control bg-light">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Waktu</label>
                        <div class="input-group">
                            <input type="text" id="detailWaktu" readonly class="form-control bg-light">
                            <span class="input-group-text">WIB</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Varian</label>
                        <input type="text" id="detailVarian" readonly class="form-control bg-light">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Hasil Oven</label>
                        <div class="input-group">
                            <input type="text" id="detailHasil" readonly class="form-control bg-light">
                            <span class="input-group-text">Ton</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Operator</label>
                        <input type="text" id="detailOperator" readonly class="form-control bg-light">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Keterangan</label>
                        <input type="text" id="detailKeterangan" readonly class="form-control bg-light">
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold">Status</label>
                        <div id="detailStatus"></div>
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Tutup</button>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function showDetail(tanggal, waktu, varian, hasil, operator, keterangan, status) {
    document.getElementById('detailTanggal').value = tanggal;
    document.getElementById('detailWaktu').value = waktu;
    document.getElementById('detailVarian').value = varian;
    document.getElementById('detailHasil').value = hasil;
    document.getElementById('detailOperator').value = operator;
    document.getElementById('detailKeterangan').value = keterangan;
    const map = {
        'terverifikasi': '<span class="status-pill status-terverifikasi">Terverifikasi</span>',
        'ditolak': '<span class="status-pill status-gagal">Ditolak</span>',
        'menunggu': '<span class="status-pill status-menunggu">Menunggu</span>'
    };
    document.getElementById('detailStatus').innerHTML = map[status] || '';
    new bootstrap.Modal(document.getElementById('modalDetail')).show();
}

// Ganti bulan via input month -> redirect pakai param bulan & tahun yang benar
function applyBulan(val) {
    if (!val) return;
    const [y, m] = val.split('-');
    const params = new URLSearchParams({ bulan: parseInt(m), tahun: parseInt(y) });
    const s = document.getElementById('searchInput').value;
    if (s) params.set('search', s);
    window.location.href = '{{ route("oven.riwayat") }}?' + params.toString();
}
</script>
@endpush
@endsection