<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $table = 'users';
    public $timestamps = false; // karena tidak pakai created_at/updated_at

    protected $fillable = [
        'nama', 'pin', 'role', 'avatar', 'status'
    ];

    // Relasi ke transaksi
    public function transaksis()
    {
        return $this->hasMany(Transaksi::class, 'kasir_id');
    }
}