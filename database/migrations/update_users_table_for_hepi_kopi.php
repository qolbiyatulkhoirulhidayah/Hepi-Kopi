<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Hapus kolom name (ganti dengan nama)
            $table->dropColumn('name');
            
            // Tambah kolom nama
            $table->string('nama')->after('id');
            
            // Tambah kolom pin
            $table->string('pin', 4)->after('nama');
            
            // Tambah kolom role
            $table->enum('role', ['owner', 'kasir'])->default('kasir')->after('pin');
            
            // Tambah kolom avatar
            $table->string('avatar')->nullable()->after('role');
            
            // Tambah kolom status
            $table->enum('status', ['aktif', 'tidak aktif'])->default('aktif')->after('avatar');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['nama', 'pin', 'role', 'avatar', 'status']);
            $table->string('name');
        });
    }
};