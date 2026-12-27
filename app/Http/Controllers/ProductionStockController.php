<?php
namespace App\Http\Controllers;

use App\Models\ProductionStock;
use App\Models\StockMutation;
use Illuminate\Http\Request;

class ProductionStockController extends Controller
{
    public function index()
    {
        $productions = ProductionStock::orderBy('tanggal', 'desc')->paginate(9);
        return view('produksi-stok.index', compact('productions'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'tanggal' => 'required|date',
            'varian' => 'required|string|max:255',
            'bahan_baku_masuk_ton' => 'required|numeric|min:0',
            'bahan_diproses_ton' => 'required|numeric|min:0',
            'hasil_gula_ton' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $validated['sisa_bahan_baku_ton'] = $validated['bahan_baku_masuk_ton'] - $validated['bahan_diproses_ton'];
        $validated['susut_ton'] = $validated['bahan_diproses_ton'] - $validated['hasil_gula_ton'];

        $produksi = ProductionStock::create($validated);
        StockMutation::catatMutasi($produksi->id, $produksi->tanggal, $validated);

        return redirect()->route('produksi-stok.index')
            ->with('success', 'Produk baru berhasil disimpan ke daftar');
    }

    public function show($id)
    {
        $produksi = ProductionStock::findOrFail($id);
        $mutasi = StockMutation::where('production_stock_id', $id)->orderBy('tanggal', 'desc')->get();
        return view('produksi-stok.show', compact('produksi', 'mutasi'));
    }

    public function edit($id)
    {
        $produksi = ProductionStock::findOrFail($id);
        return view('produksi-stok.edit', compact('produksi'));
    }

    public function update(Request $request, $id)
    {
        $produksi = ProductionStock::findOrFail($id);

        $validated = $request->validate([
            'tanggal' => 'required|date',
            'varian' => 'required|string|max:255',
            'bahan_baku_masuk_ton' => 'required|numeric|min:0',
            'bahan_diproses_ton' => 'required|numeric|min:0',
            'hasil_gula_ton' => 'required|numeric|min:0',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $validated['sisa_bahan_baku_ton'] = $validated['bahan_baku_masuk_ton'] - $validated['bahan_diproses_ton'];
        $validated['susut_ton'] = $validated['bahan_diproses_ton'] - $validated['hasil_gula_ton'];

        $produksi->update($validated);

        return redirect()->route('produksi-stok.index')
            ->with('success', 'Perubahan data Produk berhasil diperbarui');
    }

    public function destroy($id)
    {
        $produksi = ProductionStock::findOrFail($id);
        StockMutation::where('production_stock_id', $id)->delete();
        $produksi->delete();

        return redirect()->route('produksi-stok.index')
            ->with('success', 'Data produksi berhasil dihapus dari daftar');
    }

    public function exportCsv()
    {
        $rows = [[
        'Tanggal', 'Varian', 'Bahan Baku Masuk (Ton)', 'Bahan Diproses (Ton)',
        'Sisa Bahan Baku (Ton)', 'Hasil Gula Semut (Ton)', 'Susut (Ton)', 'Keterangan',
        ]];

        foreach (ProductionStock::orderBy('tanggal', 'desc')->get() as $p) {
            $rows[] = [
                $p->tanggal->format('d/m/Y'),
                $p->varian,
                (float) $p->bahan_baku_masuk_ton,
                (float) $p->bahan_diproses_ton,
                (float) $p->sisa_bahan_baku_ton,
                (float) $p->hasil_gula_ton,
                (float) $p->susut_ton,
                $p->keterangan ?? '-',
            ];
        }

        return \App\Support\SimpelXlsx::download('laporan-produksi-' . date('Y-m-d') . '.xlsx', $rows);
    }

    public function apiIndex()
    {
        return response()->json(ProductionStock::orderBy('tanggal', 'desc')->get());
    }
}