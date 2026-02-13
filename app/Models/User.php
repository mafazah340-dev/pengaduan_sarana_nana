<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';

    protected $primaryKey = 'id_user';
    public $incrementing = true;   // ⬅️ WAJIB
    protected $keyType = 'int';    // ⬅️ WAJIB

    public $timestamps = true;

    protected $fillable = [
        'username',
        'password',
        'name',
        'role',
        'nisn',
        'photo', // ⬅️ WAJIB BIAR FOTO KE-SAVE
    ];

    protected $hidden = [
        'password',
    ];
}
