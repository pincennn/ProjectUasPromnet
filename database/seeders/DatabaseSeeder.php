<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. BUAT AKUN ADMIN & USER (Untuk Login Nanti)
        // ---------------------------------------------
        DB::table('users')->insert([
            [
                'name' => 'Master Trader (Admin)',
                'email' => 'admin@forex.com',
                'role' => 'admin', // Sesuai kolom enum yang kita buat
                'password' => Hash::make('password'), // Passwordnya: password
                'address' => 'Kantor Pusat Wall Street No. 1',
                'phone' => '081234567890',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Budi Scalper (Pengunjung)',
                'email' => 'user@gmail.com',
                'role' => 'user',
                'password' => Hash::make('password'), // Passwordnya: password
                'address' => 'Jl. Sudirman Jakarta',
                'phone' => '089876543210',
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);

        // 2. BUAT DATA PRODUK FOREX
        // ---------------------------------------------
        DB::table('products')->insert([
            [
                'name' => 'E-Book: Teknik Sniping XAUUSD',
                'price' => 150000,
                'stock' => 99, // Stok lisensi e-book
                'description' => 'Panduan lengkap trading emas (Gold) dengan modal minim profit maksimal. PDF 100 Halaman.',
                'image' => 'ebook-gold.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Robot Trading (EA) Anti-MC V2',
                'price' => 2500000,
                'stock' => 10, // Stok terbatas (License Key)
                'description' => 'Expert Advisor otomatis. Fitur auto-compounding dan news filter. Profit konsisten 10% per bulan.',
                'image' => 'robot-ea.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Indikator Custom: Support Resistance',
                'price' => 350000,
                'stock' => 50,
                'description' => 'Indikator MT4 yang otomatis menggambar garis support dan resistance valid. Cocok untuk pemula.',
                'image' => 'indikator-sr.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Mentoring Private 1-on-1 (1 Bulan)',
                'price' => 5000000,
                'stock' => 3, // Stok sangat sedikit (Slot Mentoring)
                'description' => 'Belajar langsung via Zoom dengan Master Trader. Live trading NFP dan FOMC.',
                'image' => 'mentoring.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Paket Sinyal VIP Telegram',
                'price' => 100000,
                'stock' => 200, // Slot member grup
                'description' => 'Akses grup VIP sinyal harian akurasi 80%. Pair Major & Cross.',
                'image' => 'signal-vip.jpg',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}