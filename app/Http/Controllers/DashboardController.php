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

        return view('dashboard.supervisor', compact('ringkasan', 'daftarPo', 'verifikasiList', 'status', 'search'));
    }

    public function verifikasi(Request $request, $id)
    {
        $request->validate([
            'catatan' => 'nullable|string|max:250',
        ]);

        // catatan: update status data & simpan ke audit log
        return back()->with('success', 'Proses Verifikasi data berhasil');
    }

    public function revisi(Request $request, $id)
    {
        $request->validate([
            'catatan' => 'nullable|string|max:250',
        ]);

        // catatan: simpan laporan selisih ke database
        return back()->with('success', 'Laporan selisih berhasil dikirim');
    }
}
