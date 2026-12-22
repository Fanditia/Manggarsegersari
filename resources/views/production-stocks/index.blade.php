@extends('layouts.app')

@section('title', 'Manajemen Stok Harian')
@section('page-title', 'Manajemen Stok Harian')

@section('content')
<div class="bg-white rounded-lg shadow-sm border border-gray-200">
    <div class="p-6 border-b border-gray-200">
        <div class="flex flex-col md:flex-row justify-between items-start md:items-center gap-4">
            <div>
                <h2 class="text-xl font-bold text-gray-800">Katalog & Stok Gula Semut</h2>
                <p class="text-sm text-gray-500 mt-1 max-w-2xl">Kelola varian gula semut, pemantauan tonase real-time, grade mesh ekspor, dan status ketersediaan gudang.</p>
            </div>
            <div class="flex gap-3">
                <button onclick="showToast('Fitur Ekspor Laporan akan segera hadir!')" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium hover:bg-gray-50 flex items-center gap-2 bg-white text-gray-700">
                    <i data-lucide="file-text" class="w-4 h-4"></i>
                    Ekspor Laporan (CSV)
                </button>
                <button onclick="toggleModal(true)" class="px-4 py-2.5 btn-primary text-white rounded-lg text-sm font-medium shadow-sm flex items-center gap-2">
                    <i data-lucide="plus" class="w-4 h-4"></i>
                    Tambah Produk Baru
                </button>
            </div>
        </div>
    </div>

    <div class="p-6 pb-4">
        <div class="relative w-full md:w-1/3">
            <i data-lucide="search" class="w-4 h-4 absolute left-3 top-1/2 -translate-y-1/2 text-gray-400"></i>
            <input type="text" id="searchInput" onkeyup="searchTable()" placeholder="Cari Data Produk" class="w-full pl-10 pr-4 py-2.5 border border-gray-300 rounded-lg text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500 bg-gray-50">
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse" id="dataTable">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-300">
                    <th class="px-6 py-3 text-sm font-medium text-gray-700 border-r border-gray-200">Tanggal</th>
                    <th class="px-6 py-3 text-sm font-medium text-gray-700 text-right border-r border-gray-200">Bahan Baku Masuk (Ton)</th>
                    <th class="px-6 py-3 text-sm font-medium text-gray-700 text-right border-r border-gray-200">Diproses (Ton)</th>
                    <th class="px-6 py-3 text-sm font-medium text-gray-700 text-right border-r border-gray-200">Sisa Bahan Baku (Ton)</th>
                    <th class="px-6 py-3 text-sm font-medium text-gray-700 text-right border-r border-gray-200">Hasil Gula Semut (Ton)</th>
                    <th class="px-6 py-3 text-sm font-medium text-gray-700 text-right border-r border-gray-200">Penyusutan / Susut (Ton)</th>
                    <th class="px-6 py-3 text-sm font-medium text-gray-700 border-r border-gray-200">Keterangan</th>
                    <th class="px-6 py-3 text-sm font-medium text-gray-700 text-center">Aksi</th>
                </tr>
            </thead>
            <tbody class="bg-white">
                @forelse($productions as $item)
                <tr class="border-b border-gray-200 hover:bg-gray-50 transition">
                    <td class="px-6 py-4 text-sm text-gray-700 border-r border-gray-200">{{ $item->tanggal->format('d/m/Y') }}</td>
                    <td class="px-6 py-4 text-sm text-gray-700 text-right border-r border-gray-200">{{ number_format($item->bahan_baku_masuk_ton, 0) }} Ton</td>
                    <td class="px-6 py-4 text-sm text-gray-700 text-right border-r border-gray-200">{{ number_format($item->bahan_diproses_ton, 0) }} Ton</td>
                    <td class="px-6 py-4 text-sm text-gray-700 text-right border-r border-gray-200">{{ number_format($item->sisa_bahan_baku_ton, 0) }} Ton</td>
                    <td class="px-6 py-4 text-sm text-gray-700 text-right border-r border-gray-200">{{ number_format($item->hasil_gula_ton, 0) }} Ton</td>
                    <td class="px-6 py-4 text-sm text-gray-700 text-right border-r border-gray-200">{{ number_format($item->susut_ton, 0) }} Ton</td>
                    <td class="px-6 py-4 text-sm text-gray-700 border-r border-gray-200">{{ $item->keterangan ?? '-' }}</td>
                    <td class="px-6 py-4 text-center">
                        <div class="flex items-center justify-center gap-2">
                            <a href="{{ route('production-stocks.show', $item->id) }}" class="inline-flex items-center gap-1 px-3 py-1.5 border border-gray-300 rounded-lg text-xs font-medium hover:bg-gray-50 text-gray-700 bg-white">
                                <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                Detail
                            </a>
                            <a href="{{ route('production-stocks.edit', $item->id) }}" class="inline-flex items-center justify-center p-1.5 border border-gray-300 rounded-lg text-gray-700 bg-white hover:bg-gray-50">
                                <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                            </a>
                            <button onclick="openConfirmModal('Apakah Anda yakin ingin menghapus data produksi ini?', () => deleteItem({{ $item->id }}))" class="inline-flex items-center justify-center p-1.5 bg-red-100 hover:bg-red-200 text-red-500 rounded-lg">
                                <i data-lucide="trash-2" class="w-3.5 h-3.5"></i>
                            </button>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="8" class="px-6 py-12 text-center text-gray-400 text-sm">Belum ada data produksi. Klik "Tambah Produk Baru" untuk memulai.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="px-6 py-4 border-t border-gray-200 flex justify-between items-center bg-white">
        <p class="text-sm text-gray-600">
            Menampilkan <span class="font-semibold text-gray-800">{{ $productions->firstItem() ?? 0 }}-{{ $productions->lastItem() ?? 0 }}</span> dari <span class="font-semibold text-gray-800">{{ $productions->total() }}</span> data harian
        </p>
        
        @if($productions->hasPages())
        <nav class="flex gap-1">
            @if($productions->onFirstPage())
                <button disabled class="px-3 py-1.5 text-sm border border-gray-300 rounded bg-gray-100 text-gray-400 cursor-not-allowed">Sebelumnya</button>
            @else
                <a href="{{ $productions->previousPageUrl() }}" class="px-3 py-1.5 text-sm border border-gray-300 rounded bg-gray-100 text-gray-700 hover:bg-gray-200">Sebelumnya</a>
            @endif

            @foreach($productions->getUrlRange(1, $productions->lastPage()) as $page => $url)
                @if($page == $productions->currentPage())
                    <button class="px-3 py-1.5 text-sm border border-yellow-500 rounded bg-yellow-500 text-white font-medium">{{ $page }}</button>
                @else
                    <a href="{{ $url }}" class="px-3 py-1.5 text-sm border border-gray-300 rounded bg-white text-gray-700 hover:bg-gray-100">{{ $page }}</a>
                @endif
            @endforeach

            @if($productions->hasMorePages())
                <a href="{{ $productions->nextPageUrl() }}" class="px-3 py-1.5 text-sm border border-gray-300 rounded bg-gray-100 text-gray-700 hover:bg-gray-200">Selanjutnya</a>
            @else
                <button disabled class="px-3 py-1.5 text-sm border border-gray-300 rounded bg-gray-100 text-gray-400 cursor-not-allowed">Selanjutnya</button>
            @endif
        </nav>
        @endif
    </div>
</div>

<!-- Modal Tambah Produk -->
<div id="modalForm" class="hidden fixed inset-0 bg-black bg-opacity-50 backdrop-blur-sm flex items-center justify-center z-50 p-4">
    <div class="bg-white rounded-xl shadow-xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-start p-6 border-b border-gray-200">
            <div>
                <h3 class="text-lg font-bold text-gray-800">Tambah Produk/ Catat Stok Baru</h3>
                <p class="text-xs text-gray-500 mt-1">Input pencatatan harian pasokan bahan baku dan output produksi gula semut.</p>
            </div>
            <button onclick="toggleModal(false)" class="text-gray-400 hover:text-gray-600">
                <i data-lucide="x" class="w-5 h-5"></i>
            </button>
        </div>

        <form action="{{ route('production-stocks.store') }}" method="POST" class="p-6">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1.5">Tanggal</label>
                    <input type="date" name="tanggal" value="{{ date('Y-m-d') }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1.5">Varian</label>
                    <input type="text" name="varian" value="Gula Nira Kelapa Aren" required class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1.5">Total Tonase PO</label>
                    <div class="relative">
                        <input type="number" name="bahan_baku_masuk_ton" id="masuk" step="0.01" required class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm pr-12 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-500 font-medium">Ton</span>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1.5">Bahan diproses</label>
                    <div class="relative">
                        <input type="number" name="bahan_diproses_ton" id="diproses" step="0.01" required class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm pr-12 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-500 font-medium">Ton</span>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1.5">Hasil Gula semut</label>
                    <div class="relative">
                        <input type="number" name="hasil_gula_ton" id="hasil" step="0.01" required class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm pr-12 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-500 font-medium">Ton</span>
                    </div>
                </div>
                <div>
                    <label class="block text-xs font-medium text-gray-700 mb-1.5">Penyusutan Gula</label>
                    <div class="relative">
                        <input type="number" id="susut_preview" readonly class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm pr-12 bg-gray-100 text-gray-500" placeholder="0">
                        <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-500 font-medium">Ton</span>
                    </div>
                    <p class="text-[10px] text-gray-400 mt-1">* Dihitung otomatis (Diproses - Hasil)</p>
                </div>
                <div class="md:col-span-2">
                    <label class="block text-xs font-medium text-gray-700 mb-1.5">Keterangan</label>
                    <input type="text" name="keterangan" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500" placeholder="Masukkan keterangan tambahan (opsional)">
                </div>
            </div>

            <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
                <button type="button" onclick="toggleModal(false)" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium hover:bg-gray-50 text-gray-700">Batal</button>
                <button type="submit" class="px-4 py-2.5 btn-primary text-white rounded-lg text-sm font-medium shadow-sm flex items-center gap-2">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    Simpan Stok Baru
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function toggleModal(show) {
        const modal = document.getElementById('modalForm');
        if (show) {
            modal.classList.remove('hidden');
        } else {
            modal.classList.add('hidden');
        }
        lucide.createIcons();
    }

    const diprosesInput = document.getElementById('diproses');
    const hasilInput = document.getElementById('hasil');
    const susutPreview = document.getElementById('susut_preview');

    function hitungSusut() {
        const diproses = parseFloat(diprosesInput.value) || 0;
        const hasil = parseFloat(hasilInput.value) || 0;
        const susut = diproses - hasil;
        susutPreview.value = susut > 0 ? susut : 0;
    }

    diprosesInput.addEventListener('input', hitungSusut);
    hasilInput.addEventListener('input', hitungSusut);

    function searchTable() {
        const input = document.getElementById('searchInput').value.toLowerCase();
        const rows = document.querySelectorAll('#dataTable tbody tr');
        rows.forEach(row => {
            const text = row.textContent.toLowerCase();
            row.style.display = text.includes(input) ? '' : 'none';
        });
    }

    function deleteItem(id) {
        const form = document.createElement('form');
        form.method = 'POST';
        form.action = '/production-stocks/' + id;
        form.innerHTML = `@csrf @method('DELETE')`;
        document.body.appendChild(form);
        form.submit();
    }
</script>
@endpush
@endsection