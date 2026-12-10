<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('nama_layanan'); // Contoh: Kiloan Reguler, Kiloan Express, Bed Cover, Sepatu
            $table->string('satuan');       // kg / pcs / pasang
            $table->integer('harga');       // Contoh: 7000
            $table->integer('estimasi_hari'); // Contoh: 2 (hari)
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};