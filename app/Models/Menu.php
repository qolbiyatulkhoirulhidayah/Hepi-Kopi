<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Menu extends Model
{
    use HasFactory;
    protected $table = 'menus';
    public $timestamps = false; // <--- TAMBAHKAN INI
    protected $fillable = ['nama', 'harga', 'stok', 'category_id', 'gambar', 'is_active'];

    public function category()
    {
        return $this->belongsTo(Category::class);
    }
}