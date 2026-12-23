@extends('layouts.admin')
@section('title', 'Manajemen Stok Harian')
@section('page-title', 'Manajemen Stok')

@section('content')
<div class="d-flex flex-wrap justify-content-between align-items-end gap-2 mb-3">
    <div>
        <h5 class="mb-1 fw-bold">Katalog &amp; Stok Gula Semut</h5>
        <small class="text-secondary">Kelola varian gula semut, pemantauan tonase real-time, grade mesh ekspor, dan status ketersediaan gudang.</small>
    </div>
    <div class="d-flex gap-2">
        <a href="{{ route('produksi-stok.csv') }}" class="btn btn-outline-secondary fw-semibold">
            <i class="bi bi-file-earmark-text"></i> Ekspor Laporan (CSV)
        </a>
        <button type="button" class="btn-accent" data-bs-toggle="modal" data-bs-target="#modalTambah">
            <i class="bi bi-plus-lg"></i> Tambah Produk Baru
        </button>
    </div>
</div>

<div class="panel p-0 overflow-hidden">
    <div class="p-3">
        <input type="text" id="searchInput" onkeyup="searchTable()" class="form-control" style="max-width:320px" placeholder="Cari Data Produk">
    </div>

    <div class="table-responsive">
        <table class="table align-middle mb-0" id="dataTable">
            <thead>
                <tr>
                    <th>TANGGAL</th>
                    <th class="text-end">BAHAN BAKU MASUK</th>
                    <th class="text-end">DIPROSES</th>
                    <th class="text-end">SISA</th>
                    <th class="text-end">HASIL GULA</th>
                    <th class="text-end">SUSUT</th>
                    <th>KETERANGAN</th>
                    <th class="text-center">AKSI</th>
                </tr>
            </thead>
            <tbody>
                @forelse($productions as $item)
                <tr>
                    <td>{{ $item->tanggal->format('d/m/Y') }}</td>
                    <td class="text-end">{{ number_format($item->bahan_baku_masuk_ton, 0) }} Ton</td>
                    <td class="text-end">{{ number_format($item->bahan_diproses_ton, 0) }} Ton</td>
                    <td class="text-end">{{ number_format($item->sisa_bahan_baku_ton, 0) }} Ton</td>
                    <td class="text-end">{{ number_format($item->hasil_gula_ton, 0) }} Ton</td>
                    <td class="text-end">{{ number_format($item->susut_ton, 0) }} Ton</td>
                    <td>{{ $item->keterangan ?? '-' }}</td>
                    <td class="text-center">
                        <div class="d-inline-flex gap-1">
                            <a href="{{ route('produksi-stok.show', $item->id) }}" 
                            class="btn-detail d-inline-flex align-items-center gap-1 px-2 py-1 border rounded" 
                            style="border-color: #D1D5DB !important; color: #374151; font-size: 12px; text-decoration: none;">
                                <i class="bi bi-eye" style="font-size: 13px;"></i>
                                <span>Detail</span>
                            </a>
                            <a href="{{ route('produksi-stok.edit', $item->id) }}" 
                            class="d-inline-flex align-items-center justify-content-center p-1 border rounded" 
                            style="border-color: #D1D5DB !important; color: #374151; background: #fff;">
                                <i class="bi bi-pencil" style="font-size: 13px;"></i>
                            </a>
                            <form action="{{ route('produksi-stok.destroy', $item->id) }}" method="POST" class="d-inline"
                                onsubmit="return confirm('Yakin hapus data produksi {{ $item->tanggal->format('d/m/Y') }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="d-inline-flex align-items-center justify-content-center p-1 border rounded" 
                                        style="border-color: #FECACA !important; color: #DC2626; background: #FEE2E2;">
                                    <i class="bi bi-trash" style="font-size: 13px;"></i>
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr><td colspan="8" class="text-center text-secondary py-4">Belum ada data produksi. Klik "Tambah Produk Baru".</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="p-3">{{ $productions->links() }}</div>
</div>

{{-- MODAL TAMBAH (Bootstrap) --}}
<div class="modal fade" id="modalTambah" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg"><div class="modal-content">
        <form action="{{ route('produksi-stok.store') }}" method="POST">
            @csrf
            <div class="modal-header">
                <h5 class="modal-title">Tambah Produk / Catat Stok Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="row g-3">
                    <div class="col-md-6">
                        <label class="form-label">Tanggal <span class="text-danger">*</span></label>
                        <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Varian <span class="text-danger">*</span></label>
                        <input type="text" name="varian" value="Gula Nira Kelapa Aren" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Bahan Baku Masuk (Ton) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="bahan_baku_masuk_ton" id="masuk" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Bahan Diproses (Ton) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="bahan_diproses_ton" id="diproses" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Hasil Gula Semut (Ton) <span class="text-danger">*</span></label>
                        <input type="number" step="0.01" min="0" name="hasil_gula_ton" id="hasil" class="form-control" required>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Susut (Ton, otomatis)</label>
                        <input type="number" id="susut_preview" readonly class="form-control bg-light">
                    </div>
                    <div class="col-12">
                        <label class="form-label">Keterangan</label>
                        <input type="text" name="keterangan" maxlength="500" class="form-control" placeholder="Opsional">
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn-accent">Simpan Stok Baru</button>
            </div>
        </form>
    </div></div>
</div>
@endsection

@push('scripts')
<script>
const diprosesInput = document.getElementById('diproses');
const hasilInput = document.getElementById('hasil');
const susutPreview = document.getElementById('susut_preview');
function hitungSusut() {
    const v = (parseFloat(diprosesInput.value) || 0) - (parseFloat(hasilInput.value) || 0);
    susutPreview.value = v > 0 ? v : 0;
}
diprosesInput.addEventListener('input', hitungSusut);
hasilInput.addEventListener('input', hitungSusut);

function searchTable() {
    const q = document.getElementById('searchInput').value.toLowerCase();
    document.querySelectorAll('#dataTable tbody tr').forEach(row => {
        row.style.display = row.textContent.toLowerCase().includes(q) ? '' : 'none';
    });
}
</script>
@endpush