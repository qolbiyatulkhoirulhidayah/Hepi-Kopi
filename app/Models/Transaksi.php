<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    use HasFactory;

    // NONAKTIFKAN TIMESTAMPS (karena tabel tidak punya created_at/updated_at)
    public $timestamps = false;

    protected $table = 'transaksis';
    protected $fillable = ['kode_transaksi', 'tanggal', 'total', 'metode', 'kasir_id'];

    public function kasir()
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }

    public function details()
    {
        return $this->hasMany(DetailTransaksi::class, 'transaksi_id');
    }
}