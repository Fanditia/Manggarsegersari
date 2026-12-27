<?php
namespace App\Http\Controllers;

use App\Models\OvenResult;
use Illuminate\Http\Request;
use Carbon\Carbon;

class OvenResultController extends Controller
{
    // 1. Beranda (3 Kartu + Tabel)
    public function index()
    {
        $totalHasil = OvenResult::where('status', 'terverifikasi')
            ->whereMonth('tanggal', now()->month)
            ->whereYear('tanggal', now()->year)
            ->sum('hasil_oven_ton');

        $totalBatch = OvenResult::where('status', 'terverifikasi')->count();
        $lastOven = OvenResult::latest()->first();

        $ovens = OvenResult::orderBy('tanggal', 'desc')->orderBy('waktu', 'desc')->paginate(8);

        return view('dashboard.pengoven', compact('ovens', 'totalHasil', 'totalBatch', 'lastOven'));
    }

    // 2. Simpan Data Baru → Trigger Modal Menunggu
    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'waktu' => 'required',
            'varian' => 'required|string|max:255',
            'hasil_oven_ton' => 'required|numeric|min:0',
            'operator' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $validated['status'] = 'menunggu';
        OvenResult::create($validated);

        return redirect()->route('pengoven.home')
            ->with('show_modal_menunggu', true);
    }

    // 3. Lihat Detail
    public function show($id)
    {
        $oven = OvenResult::findOrFail($id);
        return view('oven.show', compact('oven'));
    }

    // 4. Form Edit
    public function edit($id)
    {
        $oven = OvenResult::findOrFail($id);
        return view('oven.edit', compact('oven'));
    }

    // 5. Update (Kirim Ulang) → Trigger Modal Menunggu
    public function update(Request $request, $id)
    {
        $oven = OvenResult::findOrFail($id);

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'waktu' => 'required',
            'varian' => 'required|string|max:255',
            'hasil_oven_ton' => 'required|numeric|min:0',
            'operator' => 'required|string|max:255',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $oven->update($validated);
        $oven->status = 'menunggu'; // Reset status jadi menunggu
        $oven->save();

        return redirect()->route('pengoven.home')
            ->with('show_modal_menunggu', true);
    }

    // 6. Hapus Data → Trigger Toast Melayang
    public function destroy($id)
    {
        $oven = OvenResult::findOrFail($id);
        $oven->delete();

        return redirect()->route('pengoven.home')
            ->with('success', 'Data hasil oven telah berhasil dihapus dari daftar');
    }

    // 7. Halaman Riwayat (dengan Search & Filter Bulan)
    public function riwayat(Request $request)
    {
        $query = OvenResult::query();

        // Filter Bulan
        if ($request->filled('bulan')) {
            $query->whereMonth('tanggal', $request->bulan)
                  ->whereYear('tanggal', $request->tahun ?? now()->year);
        }

        // Search
        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(function($qr) use ($q) {
                $qr->where('varian', 'like', "%{$q}%")
                   ->orWhere('operator', 'like', "%{$q}%")
                   ->orWhere('keterangan', 'like', "%{$q}%");
            });
        }

        $ovens = $query->orderBy('tanggal', 'desc')->orderBy('waktu', 'desc')->paginate(8);

        // Data untuk tampilan filter
        $filterBulan = $request->bulan ?? now()->month;
        $filterTahun = $request->tahun ?? now()->year;
        $namaBulan = Carbon::createFromDate($filterTahun, $filterBulan, 1)->translatedFormat('F Y');

        return view('oven.riwayat', compact('ovens', 'namaBulan', 'filterBulan', 'filterTahun'));
    }

    public function apiIndex()
    {
        return response()->json(\App\Models\OvenResult::orderByDesc('tanggal')->get());
    }
}