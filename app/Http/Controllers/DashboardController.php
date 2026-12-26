<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status', 'semua');

        // Data sementara sebelum dihubungkan ke database
        $ringkasan = [
            'po_target' => 54.8,
            'po_terkirim' => 29.0,
            'po_sisa' => 25.8,
            'jadwal_terdekat' => 'Senin, 12 Juli 2028',
            'buyer_terdekat' => 'PT Coco Sugar Indonesia',
            'vol_terdekat' => '9.0 Ton',
            'bahan_masuk' => 4.0,
            'produksi_jadi' => 1.5,
            'produksi_proses' => 2.5,
            'perlu_cek' => 67,
        ];

        $daftarPo = collect([
            [
                'id' => 1,
                'nama' => 'PT Coco Sugar Indonesia',
                'tag' => 'INTL',
                'kode' => 'Ekspor Internasional #PO-IEC-123',
                'total' => '72.0 Ton',
                'terkirim' => '50.0 Ton',
                'target' => 'Jumat, 19 Januari 2029',
                'status' => 'proses',
            ],
            [
                'id' => 2,
                'nama' => 'PT Coco Sugar Indonesia',
                'tag' => 'INTL',
                'kode' => 'Ekspor Internasional #PO-IEC-123',
                'total' => '72.0 Ton',
                'terkirim' => '50.0 Ton',
                'target' => 'Jumat, 19 Januari 2029',
                'status' => 'menunggu',
            ],
        ]);

        if ($search) {
            $daftarPo = $daftarPo->filter(
                fn ($item) => str_contains(strtolower($item['nama']), strtolower($search))
            );
        }

        if ($status !== 'semua') {
            $daftarPo = $daftarPo->where('status', $status);
        }

        $verifikasiList = [
            [
                'id' => 10,
                'judul' => 'Hasil Oven #10',
                'waktu' => '12.11 WIB',
                'waktu_detail' => 'Hari Ini, 10:30 WIB',
                'jumlah' => '100',
                'satuan' => 'Ton',
                'produk' => 'Gula Nira Kelapa Aren',
                'operator' => 'Pak Handoyono',
                'jabatan' => 'Operator Mesin Oven',
                'verified' => false,
            ],
            [
                'id' => 11,
                'judul' => 'Hasil Oven #11',
                'waktu' => '14.11 WIB',
                'waktu_detail' => 'Hari Ini, 14:11 WIB',
                'jumlah' => '10',
                'satuan' => 'Ton',
                'produk' => 'Gula Nira Kelapa Aren',
                'operator' => 'Pak Mulyono',
                'jabatan' => 'Operator Mesin Oven',
                'verified' => false,
            ],
        ];
        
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
        $verifikasiState = session('supervisor_verifikasi_state', []);
        $wasProcessed = isset($verifikasiState[$id]);

        $verifikasiState[$id] = [
            'status'      => 'approved',
            'verified_by' => 'Supervisor ' . ($request->user()->name ?? 'Ade'),
            'catatan'     => $request->input('catatan'),
        ];
        
        $offset = (int) session('supervisor_perlu_cek_offset', 0);
         if (!$wasProcessed) {
            $offset++;
            }
        
        session([
            'supervisor_verifikasi_state'   => $verifikasiState,
            'supervisor_perlu_cek_offset' => $offset,
        ]);
        
        return redirect()
        ->route('supervisor.dashboard')
        ->with('success', 'Proses Verifikasi data berhasil');
        }
        
        public function revisi(Request $request, $id)
        {
            $verifikasiState = session('supervisor_verifikasi_state', []);
            $wasProcessed = isset($verifikasiState[$id]);
            
            $verifikasiState[$id] = [
                'status'      => 'revised',
                'verified_by' => 'Supervisor ' . ($request->user()->name ?? 'Ade'),
                'catatan'     => $request->input('catatan'),
            ];
            
            $offset = (int) session('supervisor_perlu_cek_offset', 0);
            if (!$wasProcessed) {
                $offset++;
                }
                
            session([
                'supervisor_verifikasi_state'   => $verifikasiState,
                'supervisor_perlu_cek_offset' => $offset,
            ]);
            
            return redirect()
             ->route('supervisor.dashboard')
             ->with('success', 'Laporan selisih / revisi berhasil dikirim');
        
    }
}