<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->string('password');
        
        // --- Kolom Tambahan ---
        // 'enum' membatasi isi kolom hanya boleh 'admin' atau 'user'
        // 'default' artinya jika tidak diisi, otomatis jadi 'user'
        $table->enum('role', ['admin', 'user'])->default('user'); 
        $table->text('address')->nullable(); // nullable artinya boleh kosong
        $table->string('phone')->nullable();
        // ----------------------

        $table->timestamp('email_verified_at')->nullable();
        $table->rememberToken();
        $table->timestamps(); // Ini otomatis buat kolom created_at & updated_at
    });
    }
};