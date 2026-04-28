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
        Schema::create('log_aktivitas', function (Blueprint $table) {
            $table->id();
            $table->string('aktor_id');          // nim user atau id_admin
            $table->enum('aktor_role', ['admin', 'user']);
            $table->string('aksi');              // e.g. 'tambah_barang', 'approve_pinjam', 'tolak_pinjam'
            $table->string('model_terkait')->nullable(); // e.g. 'barang', 'peminjaman', 'user'
            $table->string('id_model_terkait')->nullable(); // id record yang diubah
            $table->json('data_lama')->nullable();   // data sebelum diubah (untuk update/delete)
            $table->json('data_baru')->nullable();   // data setelah diubah
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('log_aktivitas');
    }
};
