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
        Schema::create('peminjamen', function (Blueprint $table) {
            $table->string('id_peminjaman')->primary();  // e.g. 'P0001'
            $table->string('nim');
            $table->string('id_barang');
            $table->string('id_admin')->nullable();       // admin yang memverifikasi
            $table->date('tanggal_pinjam');
            $table->date('tanggal_kembali');              // tanggal rencana kembali
            $table->date('tanggal_dikembalikan_aktual')->nullable(); // tambahan: tanggal aktual dikembalikan
            $table->unsignedBigInteger('denda')->default(0); // denda akumulatif (dihitung saat pengembalian)
            $table->enum('status', [
                'Menunggu',         // user submit, belum diverifikasi admin
                'Diverifikasi',     // admin sudah approve
                'Ditolak',          // admin menolak permintaan
                'Telah Dikembalikan' // barang sudah kembali
            ])->default('Menunggu');
            $table->text('catatan')->nullable();          // tambahan: catatan dari admin/user
            $table->timestamps();
 
            $table->foreign('nim')->references('nim')->on('users')->onDelete('cascade');
            $table->foreign('id_barang')->references('id_barang')->on('barangs')->onDelete('restrict');
            $table->foreign('id_admin')->references('id_admin')->on('admins')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjamen');
    }
};
