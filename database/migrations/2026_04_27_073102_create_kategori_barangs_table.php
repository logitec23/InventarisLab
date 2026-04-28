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
        Schema::create('kategori_barangs', function (Blueprint $table) {
            $table->id();
            $table->string('nama_kategori')->unique();  // e.g. 'Alat Ukur', 'Elektronik', 'Mekanik'
            $table->text('deskripsi')->nullable();
            $table->timestamps();
        });
 
        // Tambah foreign key ke tabel barang setelah kategori dibuat
        Schema::table('barangs', function (Blueprint $table) {
            $table->unsignedBigInteger('id_kategori')->nullable()->after('jenis');
            $table->foreign('id_kategori')->references('id')->on('kategori_barangs')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kategori_barangs');
    }
};
