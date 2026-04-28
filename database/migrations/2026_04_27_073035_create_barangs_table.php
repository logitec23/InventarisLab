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
        Schema::create('barangs', function (Blueprint $table) {
            $table->string('id_barang')->primary();     // e.g. 'B0001'
            $table->string('nama_barang');
            $table->unsignedInteger('jumlah')->default(0);
            $table->unsignedInteger('jumlah_awal')->default(0); // tambahan: stok awal sebelum ada peminjaman
            $table->string('jenis');                    // jenis/kategori barang
            $table->enum('kondisi', ['Baik', 'Rusak Ringan', 'Rusak Berat'])->default('Baik');
            $table->text('deskripsi')->nullable();
            $table->unsignedBigInteger('denda')->default(0); // denda per hari keterlambatan (Rupiah)
            $table->string('foto')->nullable();         // tambahan: foto barang
            $table->string('lokasi')->nullable();       // tambahan: lokasi penyimpanan di lab
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('barangs');
    }
};
