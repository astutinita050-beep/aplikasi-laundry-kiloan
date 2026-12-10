<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('kode_invoice')->unique(); // Contoh: LND-20261124-001
            $table->string('nama_pelanggan');
            $table->string('no_hp');
            $table->enum('kategori_pelanggan', ['Mahasiswa/Kos', 'Karyawan', 'Keluarga', 'Umum']);
            $table->foreignId('service_id')->constrained('services')->onDelete('cascade');
            $table->decimal('berat_atau_jumlah', 8, 2); // Mendukung desimal misal 3.5 kg
            $table->integer('total_harga');
            $table->dateTime('estimasi_selesai');
            $table->enum('status_cucian', ['Diterima', 'Dicuci', 'Disetrika', 'Siap Diambil', 'Selesai'])->default('Diterima');
            $table->enum('status_bayar', ['Belum Lunas', 'Lunas'])->default('Belum Lunas');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};