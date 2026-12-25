<?php
namespace Database\Seeders;

use App\Models\ProductionStock;
use App\Models\StockMutation;
use Illuminate\Database\Seeder;

class ProductionStockSeeder extends Seeder
{
    public function run(): void
    {
        $produksiData = [
            ['tanggal' => '2027-01-29', 'varian' => 'Gula Nira 1', 'bahan_baku_masuk_ton' => 20, 'bahan_diproses_ton' => 10, 'hasil_gula_ton' => 8],
            ['tanggal' => '2027-01-29', 'varian' => 'Gula Nira 2', 'bahan_baku_masuk_ton' => 20, 'bahan_diproses_ton' => 10, 'hasil_gula_ton' => 8],
            ['tanggal' => '2027-01-29', 'varian' => 'Gula Nira 3', 'bahan_baku_masuk_ton' => 20, 'bahan_diproses_ton' => 11, 'hasil_gula_ton' => 8],
            ['tanggal' => '2027-01-29', 'varian' => 'Gula Nira 4', 'bahan_baku_masuk_ton' => 20, 'bahan_diproses_ton' => 11, 'hasil_gula_ton' => 8],
            ['tanggal' => '2027-01-29', 'varian' => 'Gula Nira 5', 'bahan_baku_masuk_ton' => 25, 'bahan_diproses_ton' => 11, 'hasil_gula_ton' => 8],
            ['tanggal' => '2027-01-29', 'varian' => 'Gula Nira 6', 'bahan_baku_masuk_ton' => 20, 'bahan_diproses_ton' => 11, 'hasil_gula_ton' => 8],
            ['tanggal' => '2027-01-29', 'varian' => 'Gula Nira 7', 'bahan_baku_masuk_ton' => 20, 'bahan_diproses_ton' => 11, 'hasil_gula_ton' => 8],
            ['tanggal' => '2027-01-29', 'varian' => 'Gula Nira 8', 'bahan_baku_masuk_ton' => 20, 'bahan_diproses_ton' => 11, 'hasil_gula_ton' => 8],
            ['tanggal' => '2027-01-29', 'varian' => 'Gula Nira 9', 'bahan_baku_masuk_ton' => 20, 'bahan_diproses_ton' => 11, 'hasil_gula_ton' => 8],
        ];

        foreach ($produksiData as $item) {
            $item['sisa_bahan_baku_ton'] = $item['bahan_baku_masuk_ton'] - $item['bahan_diproses_ton'];
            $item['susut_ton'] = $item['bahan_diproses_ton'] - $item['hasil_gula_ton'];
            $item['keterangan'] = $item['varian'] . ' - Lolos QA';
            
            $produksi = ProductionStock::create($item);
            StockMutation::catatMutasi($produksi->id, $produksi->tanggal, $item);
        }
    }
}