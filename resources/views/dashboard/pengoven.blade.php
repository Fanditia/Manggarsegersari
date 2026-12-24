@extends('layouts.admin')
@section('title', 'Beranda Tim Pengoven')
@section('page-title', 'Beranda Tim Pengoven')

@section('content')
<!-- 3 Kartu Statistik -->
<div class="row g-3 mb-4">
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-label">Total Hasil Oven Bulan Ini</div>
            <div class="stat-value">{{ number_format($totalHasil ?? 0, 0) }} <span class="stat-unit">Ton</span></div>
            <small class="text-muted">Hasil produksi gula semut</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-label">Jumlah Pengovenan</div>
            <div class="stat-value">{{ $totalBatch ?? 0 }} <span class="stat-unit">Batch Selesai</span></div>
            <small class="text-muted">Terakhir dioven: {{ $lastOven ? \Carbon\Carbon::parse($lastOven->waktu)->format('H:i') : '—' }} WIB</small>
        </div>
    </div>
    <div class="col-md-4">
        <div class="stat-card">
            <div class="stat-label">Varian Terakhir Dioven</div>
            <div class="stat-value" style="font-size:22px;">{{ $lastOven->varian ?? 'Gula Nira Kelapa Aren' }}</div>
            <small class="text-muted">Input terakhir: {{ $lastOven ? number_format($lastOven->hasil_oven_ton, 0) : 100 }} Ton</small>
        </div>
    </div>
</div>

<!-- Tabel Daftar Hasil Oven -->
<div class="panel">
    <div class="d-flex justify-content-between align-items-center mb-3 flex-wrap gap-2">
        <div>
            <h5 class="fw-bold mb-1">Daftar Hasil Oven</h5>
            <p class="text-muted mb-0 small">Catat dan kelola hasil produksi gula semut setelah pengovenan</p>
        </div>
        <button class="btn btn-accent" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg"></i> Tambah Hasil Oven
        </button>
    </div>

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
                        {{-- Tombol Detail: netral (putih/abu) sesuai Figma, logika beda per status --}}
                        @if($oven->status === 'terverifikasi')
                            <button class="btn btn-sm me-1" style="background:#fff;border:1px solid #D1D5DB;color:#374151;" onclick="mssOpenTerverifikasi()">
                                <i class="bi bi-eye"></i> Detail
                            </button>
                        @elseif($oven->status === 'ditolak')
                            <button class="btn btn-sm me-1" style="background:#fff;border:1px solid #D1D5DB;color:#374151;" onclick="mssOpenEditDitolak({{ $oven->id }})">
                                <i class="bi bi-eye"></i> Detail
                            </button>
                        @else
                            <button class="btn btn-sm me-1" style="background:#fff;border:1px solid #D1D5DB;color:#374151;"
                                onclick="showDetail('{{ $oven->tanggal->format('d/m/Y') }}', '{{ \Carbon\Carbon::parse($oven->waktu)->format('H.i') }}', '{{ addslashes($oven->varian) }}', '{{ $oven->hasil_oven_ton }}', '{{ addslashes($oven->operator) }}', '{{ addslashes($oven->keterangan ?? '') }}', '{{ $oven->status }}')">
                                <i class="bi bi-eye"></i> Detail
                            </button>
                        @endif
                        {{-- Tombol Hapus: muncul di SEMUA baris (termasuk Terverifikasi) sesuai Figma --}}
                        <button class="btn btn-sm" style="background:#FEE2E2;border:1px solid #FECACA;color:#DC2626;" onclick="mssOpenHapus({{ $oven->id }})">
                            <i class="bi bi-trash"></i>
                        </button>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center py-4 text-muted">Belum ada data hasil oven. Klik "Tambah Hasil Oven" untuk memulai.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="d-flex justify-content-between align-items-center mt-3 flex-wrap gap-2">
        <small class="text-muted">Menampilkan {{ $ovens->firstItem() ?? 0 }} dari {{ $ovens->total() }} data hasil oven</small>
        {{ $ovens->links() }}
    </div>
</div>

<!-- Modal Tambah Hasil Oven -->
<div class="modal fade" id="modalTambah" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header">
                <div>
                    <h5 class="modal-title fw-bold">Tambah Hasil Oven</h5>
                    <small class="text-muted">Catat hasil gula semut yang selesai dioven</small>
                </div>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('oven-results.store') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Tanggal</label>
                            <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Waktu</label>
                            <div class="input-group">
                                <input type="time" name="waktu" value="{{ date('H:i') }}" class="form-control" required>
                                <span class="input-group-text">WIB</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Varian</label>
                            <input type="text" name="varian" value="Gula Nira Kelapa Aren" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Hasil Oven</label>
                            <div class="input-group">
                                <input type="number" name="hasil_oven_ton" step="0.01" class="form-control" required>
                                <span class="input-group-text">Ton</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Operator</label>
                            <input type="text" name="operator" value="Pak Mulyono" class="form-control" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label small fw-semibold">Keterangan</label>
                            <input type="text" name="keterangan" class="form-control" placeholder="Masukkan keterangan (opsional)">
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-accent"><i class="bi bi-check-lg"></i> Simpan Hasil Baru</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Modal Detail (status menunggu) -->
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
</script>
@endpush
@endsection