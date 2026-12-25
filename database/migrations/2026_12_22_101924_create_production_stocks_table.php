<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('production_stocks', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal');
            $table->string('varian')->default('Gula Nira Kelapa Aren');
            $table->decimal('bahan_baku_masuk_ton', 12, 2)->default(0);
            $table->decimal('bahan_diproses_ton', 12, 2)->default(0);
            $table->decimal('sisa_bahan_baku_ton', 12, 2)->default(0);
            $table->decimal('hasil_gula_ton', 12, 2)->default(0);
            $table->decimal('susut_ton', 12, 2)->default(0);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('production_stocks');
    }
};