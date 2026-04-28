<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengembalian extends Model
{
    protected $table      = 'pengembalians';
    protected $primaryKey = 'id_pengembalian';
    protected $keyType    = 'string';
    public $incrementing  = false;

    protected $fillable = [
        'id_pengembalian',
        'id_peminjaman',
        'tanggal_dikembalikan',
        'denda',
        'kondisi_saat_kembali',
        'id_admin_penerima',
        'keterangan',
    ];

    protected $casts = [
        'tanggal_dikembalikan' => 'date',
        'denda'                => 'integer',
    ];

    public static function generateId(): string
    {
        $last = self::orderBy('id_pengembalian', 'desc')->value('id_pengembalian');
        $num  = $last ? ((int) substr($last, 1)) + 1 : 1;
        return 'K' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    // ─── Relasi ───────────────────────────────────────────────

    public function peminjaman()
    {
        return $this->belongsTo(Peminjaman::class, 'id_peminjaman', 'id_peminjaman');
    }

    public function adminPenerima()
    {
        return $this->belongsTo(Admin::class, 'id_admin_penerima', 'id_admin');
    }
}