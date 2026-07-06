<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class MenuSeeder extends Seeder
{
    public function run()
    {
        $menus = [
            ['nama' => 'HEPI BERRYCANO', 'harga' => 8000, 'stok' => 18, 'kategori' => 'Coffee'],
            ['nama' => 'HEPI AMERICANO', 'harga' => 8000, 'stok' => 18, 'kategori' => 'Coffee'],
            ['nama' => 'HEPI KOPIS GULA AREN', 'harga' => 10000, 'stok' => 18, 'kategori' => 'Coffee'],
            ['nama' => 'KOPI SUSU HEPI', 'harga' => 10000, 'stok' => 18, 'kategori' => 'Coffee'],
            ['nama' => 'HEPI SALTED CARAMEL', 'harga' => 12000, 'stok' => 18, 'kategori' => 'Coffee'],
            ['nama' => 'HEPI VANILLA LATTE', 'harga' => 12000, 'stok' => 18, 'kategori' => 'Coffee'],
        ];
        DB::table('menus')->insert($menus);
    }
}
