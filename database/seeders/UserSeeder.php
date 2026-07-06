<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;

class UserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'nama' => 'Chavia Vebby',
            'pin' => '1234',
            'role' => 'owner',
            'avatar' => 'default-avatar.png',
            'status' => 'aktif'
        ]);

        User::create([
            'nama' => 'Ghaalii Putra A.',
            'pin' => '5678',
            'role' => 'kasir',
            'avatar' => 'default-avatar.png',
            'status' => 'aktif'
        ]);
    }
}