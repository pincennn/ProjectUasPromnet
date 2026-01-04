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
    Schema::create('transactions', function (Blueprint $table) {
        $table->id();
        
        // Relasi ke tabel users
        // constrained() artinya menyambung ke id di tabel users
        // onDelete('cascade') artinya jika User dihapus, transaksinya ikut terhapus
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        
        $table->integer('total_price');
        $table->enum('status', ['unpaid', 'paid', 'sent', 'completed'])->default('unpaid');
        $table->date('transaction_date'); // Atau gunakan timestamps() saja cukup
        $table->timestamps();
    });
    }
};
