<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Peminjaman extends Model
{
    protected $table      = 'peminjamen';
    protected $primaryKey = 'id_peminjaman';
    protected $keyType    = 'string';
    public $incrementing  = false;

    protected $fillable = [
        'id_peminjaman',
        'nim',
        'id_barang',
        'id_admin',
        'tanggal_pinjam',
        'tanggal_kembali',
        'tanggal_dikembalikan_aktual',
        'denda',
        'status',
        'catatan',
    ];

    protected $casts = [
        'tanggal_pinjam'              => 'date',
        'tanggal_kembali'             => 'date',
        'tanggal_dikembalikan_aktual' => 'date',
        'denda'                       => 'integer',
    ];


    public static function generateId(): string
    {
        $last = self::orderBy('id_peminjaman', 'desc')->value('id_peminjaman');
        $num  = $last ? ((int) substr($last, 1)) + 1 : 1;
        return 'P' . str_pad($num, 4, '0', STR_PAD_LEFT);
    }

    public function hitungDenda(): int
    {
        $today         = now()->startOfDay();
        $batasKembali  = $this->tanggal_kembali->startOfDay();

        if ($today->lte($batasKembali)) {
            return 0;
        }

        $hariTerlambat = $batasKembali->diffInDays($today);
        $dendaPerHari  = $this->barang?->denda ?? 0;

        return $hariTerlambat * $dendaPerHari;
    }

    public function terlambat(): bool
    {
        return $this->status === 'Diverifikasi'
            && now()->startOfDay()->gt($this->tanggal_kembali);
    }

    // ─── Relasi ───────────────────────────────────────────────

    public function user()
    {
        return $this->belongsTo(User::class, 'nim', 'nim');
    }

    public function barang()
    {
        return $this->belongsTo(Barang::class, 'id_barang', 'id_barang');
    }

    public function admin()
    {
        return $this->belongsTo(Admin::class, 'id_admin', 'id_admin');
    }

    public function pengembalian()
    {
        return $this->hasOne(Pengembalian::class, 'id_peminjaman', 'id_peminjaman');
    }
}