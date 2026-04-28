<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class LogAktivitas extends Model
{
    protected $table      = 'log_aktivitas';
    public $updatedAt     = false;

    protected $fillable = [
        'aktor_id',
        'aktor_role',
        'aksi',
        'model_terkait',
        'id_model_terkait',
        'data_lama',
        'data_baru',
        'ip_address',
        'user_agent',
    ];

    protected $casts = [
        'data_lama' => 'array',
        'data_baru' => 'array',
    ];

    public static function catat(
        string $aktorId,
        string $aktorRole,
        string $aksi,
        string $modelTerkait = null,
        string $idModel = null,
        array  $dataLama = null,
        array  $dataBaru = null
    ): void {
        self::create([
            'aktor_id'          => $aktorId,
            'aktor_role'        => $aktorRole,
            'aksi'              => $aksi,
            'model_terkait'     => $modelTerkait,
            'id_model_terkait'  => $idModel,
            'data_lama'         => $dataLama,
            'data_baru'         => $dataBaru,
            'ip_address'        => request()->ip(),
            'user_agent'        => request()->userAgent(),
        ]);
    }
}