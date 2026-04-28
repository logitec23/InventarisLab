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
        Schema::create('pengembalians', function (Blueprint $table) {
            $table->string('id_pengembalian')->primary(); // e.g. 'K0001'
            $table->string('id_peminjaman');
            $table->date('tanggal_dikembalikan');
            $table->unsignedBigInteger('denda')->default(0); // total denda yang dikenakan
            $table->enum('kondisi_saat_kembali', ['Baik', 'Rusak Ringan', 'Rusak Berat'])->default('Baik'); // tambahan
            $table->string('id_admin_penerima')->nullable(); // tambahan: admin yang menerima pengembalian
            $table->text('keterangan')->nullable();           // tambahan: catatan kondisi/keterangan lainnya
            $table->timestamps();
 
            $table->foreign('id_peminjaman')->references('id_peminjaman')->on('peminjamen')->onDelete('cascade');
            $table->foreign('id_admin_penerima')->references('id_admin')->on('admins')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengembalians');
    }
};
