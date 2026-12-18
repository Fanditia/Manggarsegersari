<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::create('allowed_emails', function (Blueprint $table) {
            $table->id();
            $table->string('email', 150)->unique();
            $table->string('role', 20); // isi: supervisor atau pengoven
            $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('allowed_emails');
}
};