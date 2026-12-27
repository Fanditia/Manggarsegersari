<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $this->call([
            UserSeeder::class,
            PilihanTetapSeeder::class,
            ProductionStockSeeder::class,
            OvenResultSeeder::class,
            PurchaseOrderSeeder::class,
            TransactionSeeder::class,
        ]);
    }
}
