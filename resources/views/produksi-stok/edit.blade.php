@extends('layouts.app')

@section('title', 'Edit Produksi')
@section('page-title', 'Edit Produksi')

@section('content')
<div class="mb-4">
    <a href="{{ route('production-stocks.index') }}" class="text-blue-600 hover:underline text-sm flex items-center gap-1">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        Kembali
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <h2 class="text-xl font-bold mb-6">Edit Data Produksi</h2>

    <form action="{{ route('production-stocks.update', $produksi->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1.5">Tanggal</label>
                <input type="date" name="tanggal" value="{{ $produksi->tanggal->format('Y-m-d') }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1.5">Varian</label>
                <input type="text" name="varian" value="{{ $produksi->varian }}" required class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1.5">Bahan Baku Masuk</label>
                <div class="relative">
                    <input type="number" name="bahan_baku_masuk_ton" value="{{ $produksi->bahan_baku_masuk_ton }}" step="0.01" required class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm pr-12 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-500 font-medium">Ton</span>
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1.5">Bahan diproses</label>
                <div class="relative">
                    <input type="number" name="bahan_diproses_ton" id="edit_diproses" value="{{ $produksi->bahan_diproses_ton }}" step="0.01" required class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm pr-12 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-500 font-medium">Ton</span>
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1.5">Hasil Gula semut</label>
                <div class="relative">
                    <input type="number" name="hasil_gula_ton" id="edit_hasil" value="{{ $produksi->hasil_gula_ton }}" step="0.01" required class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm pr-12 focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500">
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-500 font-medium">Ton</span>
                </div>
            </div>
            <div>
                <label class="block text-xs font-medium text-gray-700 mb-1.5">Penyusutan Gula</label>
                <div class="relative">
                    <input type="number" id="edit_susut" value="{{ $produksi->susut_ton }}" readonly class="w-full border border-gray-200 rounded-lg px-3 py-2.5 text-sm pr-12 bg-gray-100 text-gray-500">
                    <span class="absolute right-3 top-1/2 -translate-y-1/2 text-xs text-gray-500 font-medium">Ton</span>
                </div>
                <p class="text-[10px] text-gray-400 mt-1">* Dihitung otomatis (Diproses - Hasil)</p>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-gray-700 mb-1.5">Keterangan</label>
                <input type="text" name="keterangan" value="{{ $produksi->keterangan }}" class="w-full border border-gray-300 rounded-lg px-3 py-2.5 text-sm focus:ring-2 focus:ring-yellow-500 focus:border-yellow-500" placeholder="Masukkan keterangan tambahan (opsional)">
            </div>
        </div>

        <div class="flex justify-end gap-3 mt-6 pt-4 border-t border-gray-200">
            <a href="{{ route('production-stocks.index') }}" class="px-4 py-2.5 border border-gray-300 rounded-lg text-sm font-medium hover:bg-gray-50 text-gray-700">Batal</a>
            <button type="submit" class="px-4 py-2.5 btn-primary text-white rounded-lg text-sm font-medium shadow-sm flex items-center gap-2">
                <i data-lucide="check" class="w-4 h-4"></i>
                Simpan Perubahan
            </button>
        </div>
    </form>
</div>

<script>
    const editDiproses = document.getElementById('edit_diproses');
    const editHasil = document.getElementById('edit_hasil');
    const editSusut = document.getElementById('edit_susut');

    function hitungSusutEdit() {
        const diproses = parseFloat(editDiproses.value) || 0;
        const hasil = parseFloat(editHasil.value) || 0;
        const susut = diproses - hasil;
        editSusut.value = susut > 0 ? susut : 0;
    }

    editDiproses.addEventListener('input', hitungSusutEdit);
    editHasil.addEventListener('input', hitungSusutEdit);
</script>
@endsection