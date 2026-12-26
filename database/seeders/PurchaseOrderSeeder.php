<?php

namespace Database\Seeders;

use App\Models\PurchaseOrder;
use App\Models\User;
use Illuminate\Database\Seeder;

class PurchaseOrderSeeder extends Seeder
{
    public function run(): void
    {
        // Hapus data lama biar nggak numpuk
        PurchaseOrder::truncate();

        $user = User::where('role', 'supervisor')->first();
        if (!$user) return;

        $data = [
            // Ekspor
            [
                'buyer_name' => 'PT Coco Sugar Indonesia',
                'contract_number' => 'CS-EXP/2026/09',
                'category' => 'Ekspor',
                'variant' => 'Gula Nira Asli',
                'total_target_ton' => 30,
                'shipped_ton' => 12,
                'target_ship_date' => '2026-09-28',
                'shipping_scheme' => 'Dikirim Ekspedisi',
                'notes' => 'Dikirim bertahap 10 Ton via Pandegan Cilongok',
                'address' => 'Jl. Gerilya No. 289B, Purwokerto Kidul, Banyumas',
                'status' => 'Dalam Proses',
                'user_id' => $user->id,
            ],
            [
                'buyer_name' => 'PT Coco Sugar Indonesia',
                'contract_number' => 'CS-EXP/2026/10',  // ← UBAH (sebelumnya duplikat)
                'category' => 'Ekspor',
                'variant' => 'Gula Nira Asli',
                'total_target_ton' => 20,
                'shipped_ton' => 7,
                'target_ship_date' => '2026-09-28',
                'shipping_scheme' => 'Dikirim Ekspedisi',
                'notes' => null,
                'address' => 'Jl. Gerilya Timur No.289B, Purwokerto Kidul, Banyumas',
                'status' => 'Dalam Proses',
                'user_id' => $user->id,
            ],
            [
                'buyer_name' => 'PT Coco Sugar Indonesia',
                'contract_number' => 'INTL-EXP/2026/05',
                'category' => 'Ekspor',
                'variant' => 'Gula Nira Asli',
                'total_target_ton' => 15,
                'shipped_ton' => 15,
                'target_ship_date' => '2026-05-12',
                'shipping_scheme' => 'Dikirim Ekspedisi',
                'notes' => null,
                'address' => 'Jl. D.I.Panjaitan No. 289B, Purwokerto Kidul, Banyumas',
                'status' => 'Selesai',
                'user_id' => $user->id,
            ],
            // Lokal
            [
                'buyer_name' => 'Grosir Indo Cilongok',
                'contract_number' => 'GIC-EXP/2026/09',  // ← UBAH (sebelumnya CS-EXP/2026/09)
                'category' => 'Lokal',
                'variant' => 'Gula Nira Asli',
                'total_target_ton' => 30,
                'shipped_ton' => 12,
                'target_ship_date' => '2026-09-28',
                'shipping_scheme' => 'Dikirim Ekspedisi',
                'notes' => null,
                'address' => 'Cilongok, Banyumas',
                'status' => 'Dalam Proses',
                'user_id' => $user->id,
            ],
            [
                'buyer_name' => 'Grosir Indo Cilongok',
                'contract_number' => 'GIC-EXP/2026/04',  // ← UBAH (sebelumnya CS-EXP/2026/04)
                'category' => 'Lokal',
                'variant' => 'Gula Nira Asli',
                'total_target_ton' => 10,
                'shipped_ton' => 8,
                'target_ship_date' => '2026-04-15',
                'shipping_scheme' => 'Pickup Buyer',
                'notes' => null,
                'address' => 'Cilongok, Banyumas',
                'status' => 'Dalam Proses',
                'user_id' => $user->id,
            ],
            [
                'buyer_name' => 'Toko Lestari Cilongok',
                'contract_number' => 'LKL-EXP/2026/05',
                'category' => 'Lokal',
                'variant' => 'Gula Nira Asli',
                'total_target_ton' => 15,
                'shipped_ton' => 7,
                'target_ship_date' => '2026-05-20',
                'shipping_scheme' => 'Pickup Buyer',
                'notes' => null,
                'address' => 'Cilongok, Banyumas',
                'status' => 'Selesai',
                'user_id' => $user->id,
            ],
        ];

        foreach ($data as $item) {
            PurchaseOrder::create($item);
        }
    }
}