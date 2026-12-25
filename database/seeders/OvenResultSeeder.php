<?php
namespace Database\Seeders;

use App\Models\OvenResult;
use Illuminate\Database\Seeder;

class OvenResultSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data lama biar nggak numpuk
        OvenResult::truncate();

        $data = [
            ['tanggal' => '2026-12-08', 'waktu' => '15:30', 'varian' => 'Gula Nira Kelapa Aren', 'hasil_oven_ton' => 100, 'operator' => 'Pak Handoyono', 'keterangan' => 'Kondisi kering optimal, lolos uji', 'status' => 'terverifikasi'],
            ['tanggal' => '2026-12-07', 'waktu' => '13:15', 'varian' => 'Gula Nira Kelapa Aren', 'hasil_oven_ton' => 10, 'operator' => 'Pak Mulyono', 'keterangan' => 'Gula kering merata, warna natural', 'status' => 'terverifikasi'],
            ['tanggal' => '2026-12-06', 'waktu' => '11:00', 'varian' => 'Gula Nira Kelapa Aren', 'hasil_oven_ton' => 20, 'operator' => 'Pak Handoyono', 'keterangan' => 'Kadar air masih tinggi, perlu dioven ulang', 'status' => 'ditolak'],
            ['tanggal' => '2026-12-05', 'waktu' => '10:00', 'varian' => 'Gula Nira Kelapa Aren', 'hasil_oven_ton' => 20, 'operator' => 'Pak Mulyono', 'keterangan' => 'Tekstur terlalu kasar, belum lolos uji', 'status' => 'ditolak'],
            ['tanggal' => '2026-12-04', 'waktu' => '09:30', 'varian' => 'Gula Nira Kelapa Aren', 'hasil_oven_ton' => 25, 'operator' => 'Pak Handoyono', 'keterangan' => 'Selesai dioven siap diayak', 'status' => 'menunggu'],
            ['tanggal' => '2026-12-03', 'waktu' => '09:00', 'varian' => 'Gula Nira Kelapa Aren', 'hasil_oven_ton' => 30, 'operator' => 'Pak Mulyono', 'keterangan' => 'Tekstur terlalu kasar, belum lolos uji', 'status' => 'ditolak'],
            ['tanggal' => '2026-12-02', 'waktu' => '08:30', 'varian' => 'Gula Nira Kelapa Aren', 'hasil_oven_ton' => 50, 'operator' => 'Pak Handoyono', 'keterangan' => 'Gula kering merata, warna natural', 'status' => 'menunggu'],
            ['tanggal' => '2026-12-01', 'waktu' => '08:00', 'varian' => 'Gula Nira Kelapa Aren', 'hasil_oven_ton' => 25, 'operator' => 'Pak Mulyono', 'keterangan' => 'Tekstur halus siap kemas', 'status' => 'terverifikasi'],
        ];

        foreach ($data as $item) {
            OvenResult::create($item);
        }
    }
}