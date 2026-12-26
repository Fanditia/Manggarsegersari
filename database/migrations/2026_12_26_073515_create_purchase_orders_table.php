<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('buyer_name', 100);
            $table->string('contract_number', 50)->unique();
            $table->enum('category', ['Ekspor', 'Lokal']);
            $table->string('variant', 100)->default('Gula Nira Asli');
            $table->decimal('total_target_ton', 10, 2)->default(0);
            $table->decimal('shipped_ton', 10, 2)->default(0);
            $table->date('target_ship_date')->nullable();
            $table->string('shipping_scheme', 100)->nullable();
            $table->text('notes')->nullable();
            $table->text('address')->nullable();
            $table->enum('status', ['Dalam Proses', 'Selesai'])->default('Dalam Proses');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};
