<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_perhitungans', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('jumlah_loop');
            $table->json('matriks_r');
            $table->json('vektor_v');
            $table->json('hasil_gauss');
            $table->json('hasil_seidel');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_perhitungans');
    }
};