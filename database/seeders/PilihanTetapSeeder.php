<?php

namespace Database\Seeders;

use App\Models\KategoriTransaksi;
use App\Models\Mitra;
use App\Models\Pekerja;
use App\Models\Produk;
use Illuminate\Database\Seeder;

class PilihanTetapSeeder extends Seeder
{
    public function run(): void
    {
        // Daftar pilihan tetap (tanpa halaman kelola)
        foreach (['Gula Nira Asli', 'Gula Nira Kelapa Aren'] as $nama) {
            Produk::updateOrCreate(['nama_produk' => $nama], ['harga' => 0, 'status_tersedia' => 'tersedia']);
        }
        foreach ([
            ['Pembelian Bahan', 'pengeluaran'], ['Pembelian Plastik/Karung', 'pengeluaran'],
            ['Operasional Lainnya', 'pengeluaran'], ['Ekspor/Penjualan', 'pemasukan'],
        ] as [$nama, $jenis]) {
            KategoriTransaksi::updateOrCreate(['nama' => $nama], ['jenis' => $jenis]);
        }

        // Data contoh (diambil dari desain Figma)
        foreach ([['Pemasak Ruswanto', 'Dapur'], ['Operator Risman', 'Oven'], ['Operator Handoyono', 'Oven'], ['Mixing Samsu', 'Mixing']] as [$nama, $divisi]) {
            Pekerja::updateOrCreate(['nama' => $nama], ['divisi' => $divisi, 'tarif_upah' => 3000, 'aktif' => true]);
        }
        Mitra::updateOrCreate(['nama_perusahaan' => 'Koperasi Berkah Manggar Satria'], [
            'jenis' => 'petani_nira', 'kontak' => '0812-3456-7890', 'alamat' => 'Cilongok Hub',
            'deskripsi' => 'Penyuplai Nira Curah & Gula Cetak Cilongok',
        ]);
        Mitra::updateOrCreate(['nama_perusahaan' => 'PT Coco Sugar Indonesia'], [
            'jenis' => 'buyer', 'tipe' => 'Ekspor', 'kontak' => '0811-9876-5432', 'alamat' => 'Purwokerto Hub',
            'deskripsi' => 'Kontrak PO Ekspor CS-EXP/2026/12 (Tanjung Emas)',
        ]);
    }
}