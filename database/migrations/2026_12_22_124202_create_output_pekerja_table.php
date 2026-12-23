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
        Schema::create('output_pekerja', function (Blueprint $table) {
            $table->id();
            $table->date('tanggal')->index();
            $table->foreignId('pekerja_id')->constrained('pekerja');
            $table->decimal('hasil_kg', 10, 2);
            $table->decimal('tarif_per_kg', 10, 2);
            $table->string('catatan_batch', 255)->nullable();
            $table->foreignId('user_id')->constrained('users');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('output_pekerja');
    }
};
