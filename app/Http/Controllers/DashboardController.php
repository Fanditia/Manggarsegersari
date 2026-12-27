<?php

namespace App\Http\Controllers;
use App\Models\OvenResult;
use App\Models\PurchaseOrder;
use App\Models\ProductionStock;

use Illuminate\Support\Str;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status', 'semua');

        $poAktif = PurchaseOrder::where('status', 'Dalam Proses')->get();


    $poJadwal = $poAktif->whereNotNull('target_ship_date');
    $terdekat = $poJadwal->filter(fn ($po) => $po->target_ship_date->gte(today()))
            ->sortBy('target_ship_date')->first()
        ?? $poJadwal->sortByDesc('target_ship_date')->first();

    $stokHariIni = ProductionStock::whereDate('tanggal', today())->get();

    $target = (float) $poAktif->sum('total_target_ton');
    $terkirim = (float) $poAktif->sum('shipped_ton');

    $ringkasan = [
        'po_target' => $target,
        'po_terkirim' => $terkirim,
        'po_sisa' => max(0, $target - $terkirim),
        'jadwal_terdekat' => $terdekat?->target_ship_date->translatedFormat('l, d F Y') ?? '-',
        'buyer_terdekat' => $terdekat?->buyer_name ?? '-',
        'vol_terdekat' => $terdekat
            ? number_format(max(0, $terdekat->total_target_ton - $terdekat->shipped_ton), 1) . ' Ton'
            : '-',
        'bahan_masuk' => (float) $stokHariIni->sum('bahan_baku_masuk_ton'),
        'produksi_jadi' => (float) $stokHariIni->sum('hasil_gula_ton'),
        'produksi_proses' => (float) $stokHariIni->sum('sisa_bahan_baku_ton'),
        'perlu_cek' => OvenResult::where('status', 'menunggu')->count(),
    ];

        $daftarPo = PurchaseOrder::latest()->get()->map(fn (PurchaseOrder $po) => [
            'id' => $po->id,
            'nama' => $po->buyer_name,
            'tag' => $po->category === 'Ekspor' ? 'INTL' : null,
            'kode' => $po->category . ' #' . $po->contract_number,
            'total' => number_format((float) $po->total_target_ton, 1) . ' Ton',
            'terkirim' => number_format((float) $po->shipped_ton, 1) . ' Ton',
            'target' => $po->target_ship_date?->translatedFormat('l, d F Y') ?? '-',
            'status' => $po->status === 'Selesai'
                ? 'selesai'
                : ((float) $po->shipped_ton > 0 ? 'proses' : 'menunggu'),
        ]);

        if ($search) {
            $daftarPo = $daftarPo->filter(
                fn ($item) => str_contains(strtolower($item['nama']), strtolower($search))
            );
        }

        if ($status !== 'semua') {
            $daftarPo = $daftarPo->where('status', $status);
        }

        $verifikasiList = OvenResult::where('status', 'menunggu')
        ->latest()
        ->take(5)
        ->get()
        ->map(fn (OvenResult $oven) => [
            'id' => $oven->id,
            'judul' => 'Hasil Oven #' . $oven->id,
            'waktu' => substr($oven->waktu, 0, 5) . ' WIB',
            'waktu_detail' => $oven->tanggal->translatedFormat('d F Y') . ', ' . substr($oven->waktu, 0, 5) . ' WIB',
            'jumlah' => (float) $oven->hasil_oven_ton,
            'satuan' => 'Ton',
            'produk' => $oven->varian,
            'operator' => $oven->operator,
            'jabatan' => 'Operator Mesin Oven',
            'verified' => false,
        ]);
        
        $stateMap = session('supervisor_verifikasi_state', []);
        $offset = (int) session('supervisor_perlu_cek_offset', 0);

        foreach ($verifikasiList as &$item) {
            $id = $item['id'] ?? null;
            if ($id !== null && isset($stateMap[$id])) {
                $item['status'] = $stateMap[$id]['status'];
                $item['verified'] = $stateMap[$id]['status'] === 'approved';
                $item['verified_by'] = $stateMap[$id]['verified_by'];
            }
        }
        unset($item);

        $ringkasan['perlu_cek'] = max(0, (int) ($ringkasan['perlu_cek'] ?? 0) - $offset);

        return view('dashboard.supervisor', compact('ringkasan', 'daftarPo', 'verifikasiList', 'status', 'search'));
    }

    public function verifikasi(Request $request, $id)
    {
        return $this->prosesVerifikasi($request, $id, 'terverifikasi', 'Proses Verifikasi data berhasil');
        }
        
        public function revisi(Request $request, $id)
        {
            return $this->prosesVerifikasi($request, $id, 'ditolak', 'Laporan selisih / revisi berhasil dikirim');
        
    }

    private function prosesVerifikasi(Request $request, $id, string $status, string $pesan)
    {
        $request->validate(['catatan' => 'nullable|string|max:250']);

        $oven = OvenResult::findOrFail($id);
        $oven->status = $status;

        if ($request->filled('catatan')) {
            $oven->keterangan = Str::limit(
                trim($oven->keterangan . ' | Catatan supervisor: ' . $request->input('catatan')),
                490
            );
        }

        $oven->save();

        return redirect()->route('supervisor.dashboard')->with('success', $pesan);
    }
}