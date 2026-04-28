<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Admin extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'admins';
    protected $primaryKey = 'id_admin';
    public $incrementing = false;
    protected $keyType = 'string';

    protected $fillable = [
        'id_admin',
        'nama',
        'no_wa',
        'email',
        'password',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
    ];

    public static function generateId()
    {
        $lastAdmin = self::orderBy('id_admin', 'desc')->first();
        if (!$lastAdmin) {
            return 'ADM001';
        }
        $lastNumber = (int) substr($lastAdmin->id_admin, 3);
        $newNumber = $lastNumber + 1;
        return 'ADM' . str_pad($newNumber, 3, '0', STR_PAD_LEFT);
    }
}