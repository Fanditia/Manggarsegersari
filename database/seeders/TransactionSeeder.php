<?php

namespace Database\Seeders;

use App\Models\Transaction;
use App\Models\User;
use Illuminate\Database\Seeder;

class TransactionSeeder extends Seeder
{
    public function run(): void
    {
        $supervisorId = User::where('role', 'supervisor')->value('id');

        $rows = [
            // Data utama sesuai desain (baris 1–6)
            [
                'type'             => 'expense',
                'transaction_date' => '2026-01-27',
                'category'         => 'Pembelian Bahan',
                'description'      => 'Pembayaran Nira',
                'amount'           => 7000000,
                'created_by'       => $supervisorId,
            ],
            [
                'type'             => 'income',
                'transaction_date' => '2026-01-26',
                'category'         => 'Ekspor/Penjualan',
                'description'      => 'Pelunas PO',
                'amount'           => 3000000,
                'created_by'       => $supervisorId,
            ],
            [
                'type'             => 'expense',
                'transaction_date' => '2026-01-26',
                'category'         => 'Pembelian Bahan',
                'description'      => 'Pembayaran Nira (Split Desain)',
                'amount'           => 7000000,
                'created_by'       => $supervisorId,
            ],
            [
                'type'             => 'expense',
                'transaction_date' => '2026-01-27',
                'category'         => 'Pembelian Bahan',
                'description'      => 'Pembayaran Nira',
                'amount'           => 7000000,
                'created_by'       => $supervisorId,
            ],
            [
                'type'             => 'expense',
                'transaction_date' => '2026-01-27',
                'category'         => 'Pembelian Bahan',
                'description'      => 'Pembayaran Nira',
                'amount'           => 7000000,
                'created_by'       => $supervisorId,
            ],
            [
                'type'             => 'expense',
                'transaction_date' => '2026-01-27',
                'category'         => 'Pembelian Bahan',
                'description'      => 'Pembayaran Nira',
                'amount'           => 7000000,
                'created_by'       => $supervisorId,
            ],
            [
                'type'             => 'expense',
                'transaction_date' => '2026-01-27',
                'category'         => 'Pembelian Bahan',
                'description'      => 'Pembayaran Nira',
                'amount'           => 7000000,
                'created_by'       => $supervisorId,
            ],

            // Penyeimbang agar total Saldo Berjalan (Kas Perusahaan) = Rp 150.000.000
            [
                'type'             => 'income',
                'transaction_date' => '2025-12-20',
                'category'         => 'Ekspor/Penjualan',
                'description'      => 'Saldo Awal Kas Pabrik Cilongok',
                'amount'           => 189000000,
                'created_by'       => $supervisorId,
            ],
        ];

        foreach ($rows as $row) {
            Transaction::firstOrCreate(
                [
                    'type'             => $row['type'],
                    'transaction_date' => $row['transaction_date'],
                    'category'         => $row['category'],
                    'description'      => $row['description'],
                    'amount'           => $row['amount'],
                ],
                $row
            );
        }
    }
}
