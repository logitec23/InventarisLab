<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class KategoriBarang extends Model
{
    protected $table = 'kategori_barangs';

    protected $fillable = [
        'nama_kategori',
        'deskripsi',
    ];

    // ─── Relasi ───────────────────────────────────────────────

    public function barang()
    {
        return $this->hasMany(Barang::class, 'id_kategori');
    }
}