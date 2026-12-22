@extends('layouts.app')

@section('title', 'Detail Produksi')
@section('page-title', 'Detail Produksi')

@section('content')
<div class="mb-4">
    <a href="{{ route('production-stocks.index') }}" class="text-blue-600 hover:underline text-sm flex items-center gap-1">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        Kembali
    </a>
</div>

<div class="bg-white rounded-xl shadow-sm border border-gray-200 p-6">
    <h2 class="text-xl font-bold mb-6">Detail Produksi – {{ $produksi->tanggal->format('d/m/Y') }}</h2>
    
    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 mb-8">
        <div class="bg-white border border-gray-300 p-4 rounded-lg">
            <p class="text-xs text-gray-600 mb-1">Tanggal</p>
            <p class="font-bold text-lg text-gray-800">{{ $produksi->tanggal->format('d/m/Y') }}</p>
        </div>
        <div class="bg-white border border-gray-300 p-4 rounded-lg">
            <p class="text-xs text-gray-600 mb-1">Varian</p>
            <p class="font-bold text-lg text-gray-800">{{ $produksi->varian }}</p>
        </div>
        <div class="bg-white border border-gray-300 p-4 rounded-lg">
            <p class="text-xs text-gray-600 mb-1">Bahan Baku Masuk</p>
            <p class="font-bold text-lg text-gray-800">{{ number_format($produksi->bahan_baku_masuk_ton, 0) }} Ton</p>
        </div>
        <div class="bg-white border border-gray-300 p-4 rounded-lg">
            <p class="text-xs text-gray-600 mb-1">Bahan Diproses</p>
            <p class="font-bold text-lg text-gray-800">{{ number_format($produksi->bahan_diproses_ton, 0) }} Ton</p>
        </div>
        <div class="bg-white border border-gray-300 p-4 rounded-lg">
            <p class="text-xs text-gray-600 mb-1">Sisa Bahan Baku</p>
            <p class="font-bold text-lg text-gray-800">{{ number_format($produksi->sisa_bahan_baku_ton, 0) }} Ton</p>
        </div>
        <div class="bg-white border border-gray-300 p-4 rounded-lg">
            <p class="text-xs text-gray-600 mb-1">Hasil Gula</p>
            <p class="font-bold text-lg text-gray-800">{{ number_format($produksi->hasil_gula_ton, 0) }} Ton</p>
        </div>
        <div class="bg-white border border-gray-300 p-4 rounded-lg">
            <p class="text-xs text-gray-600 mb-1">Penyusutan / Susut</p>
            <p class="font-bold text-lg text-gray-800">{{ number_format($produksi->susut_ton, 0) }} Ton</p>
        </div>
        <div class="bg-white border border-gray-300 p-4 rounded-lg">
            <p class="text-xs text-gray-600 mb-1">Keterangan</p>
            <p class="font-bold text-lg text-gray-800">{{ $produksi->keterangan ?? '-' }}</p>
        </div>
    </div>

    <h3 class="font-bold text-xl mb-4">Riwayat Mutasi Stok</h3>
    <div class="overflow-x-auto">
        <table class="w-full border-collapse">
            <thead>
                <tr class="bg-gray-50 border-b border-gray-200">
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Tanggal</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Status</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Jenis</th>
                    <th class="px-4 py-3 text-right text-sm font-medium text-gray-700">Jumlah (Ton)</th>
                    <th class="px-4 py-3 text-left text-sm font-medium text-gray-700">Keterangan</th>
                </tr>
            </thead>
            <tbody>
                @forelse($mutasi as $m)
                <tr class="border-b border-gray-200">
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $m->tanggal->format('d/m/Y') }}</td>
                    <td class="px-4 py-3 text-sm">
                        @if($m->tipe == 'masuk')
                            <span class="inline-block px-3 py-1 rounded-lg text-xs font-medium bg-green-100 text-green-700">Masuk</span>
                        @elseif($m->tipe == 'keluar')
                            <span class="inline-block px-3 py-1 rounded-lg text-xs font-medium bg-blue-100 text-blue-700">Keluar</span>
                        @elseif($m->tipe == 'susut')
                            <span class="inline-block px-3 py-1 rounded-lg text-xs font-medium bg-red-100 text-red-700">Susut</span>
                        @elseif($m->tipe == 'produksi')
                            <span class="inline-block px-3 py-1 rounded-lg text-xs font-medium bg-yellow-100 text-yellow-700">Produksi</span>
                        @endif
                    </td>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $m->jenis_stok }}</td>
                    <td class="px-4 py-3 text-sm text-gray-700 text-right">{{ number_format($m->jumlah_ton, 0) }} Ton</td>
                    <td class="px-4 py-3 text-sm text-gray-700">{{ $m->keterangan }}</td>
                </tr>
                @empty
                <tr>
                    <td colspan="5" class="px-4 py-4 text-center text-gray-400 text-sm">Tidak ada riwayat mutasi.</td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection