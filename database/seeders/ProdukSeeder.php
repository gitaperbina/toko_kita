<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Produk;

class ProdukSeeder extends Seeder
{
    public function run()
    {
        Produk::create([
            'nama_produk' => 'Sepatu Nike',
            'harga' => 500000,
            'deskripsi' => 'Sepatu lari premium untuk performa maksimal',
            'stok' => 10,
            'gambar' => null,
        ]);

        Produk::create([
            'nama_produk' => 'Tas Eiger',
            'harga' => 350000,
            'deskripsi' => 'Tas gunung berkualitas tinggi',
            'stok' => 5,
            'gambar' => null,
        ]);

        Produk::create([
            'nama_produk' => 'Jam Tangan Casio',
            'harga' => 250000,
            'deskripsi' => 'Jam tangan digital dengan fitur lengkap',
            'stok' => 8,
            'gambar' => null,
        ]);
    }
}