<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('stock_mutations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('production_stock_id')->constrained()->onDelete('cascade');
            $table->date('tanggal');
            $table->enum('tipe', ['masuk', 'keluar', 'susut', 'produksi']);
            $table->string('jenis_stok');
            $table->decimal('jumlah_ton', 12, 2);
            $table->text('keterangan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stock_mutations');
    }
};