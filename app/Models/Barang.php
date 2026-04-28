<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Barang extends Model
{
    protected $table      = 'barangs';
    protected $primaryKey = 'id_barang';
    protected $keyType    = 'string';
    public $incrementing  = false;

    protected $fillable = [
        'id_barang',
        'nama_barang',
        'jumlah',
        'jumlah_awal',
        'jenis',
        'id_kategori',
        'kondisi',
        'deskripsi',
        'denda',
        'foto',
        'lokasi',
    ];

    protected $casts = [
        'jumlah'      => 'integer',
        'jumlah_awal' => 'integer',
        'denda'       => 'integer',
    ];


    public static function generateId(): string
    {
        $last = self::orderBy('id_barang', 'desc')->value('id_barang');
        $num  = $last ? ((int) substr($last, 1)) + 1 : 1;
        return 'B' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    public function tersedia(): bool
    {
        return $this->jumlah > 0 && $this->kondisi !== 'Rusak Berat';
    }

    // Relasi

    public function kategori()
    {
        return $this->belongsTo(KategoriBarang::class, 'id_kategori');
    }

    public function peminjaman()
    {
        return $this->hasMany(Peminjaman::class, 'id_barang', 'id_barang');
    }

    public function peminjamanAktif()
    {
        return $this->hasMany(Peminjaman::class, 'id_barang', 'id_barang')
                    ->whereIn('status', ['Menunggu', 'Diverifikasi']);
    }
}