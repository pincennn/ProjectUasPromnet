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
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->integer('price'); // Gunakan integer untuk Rupiah (tanpa koma)
        $table->integer('stock');
        $table->text('description')->nullable();
        $table->string('image')->nullable(); // Menyimpan path/nama file gambar
        $table->timestamps();
    });
    }
};
