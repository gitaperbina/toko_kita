<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    //Memberi tahu Laravel bahwa Model ini untuk Table 'produks'
    protected $table='produks';

    // Mass Assigmen Mendaftarkan kolom-kolom yang DIIZINKAN untuk diisi dari form
    protected $fillable = ['nama_produk','harga','deskripsi','stok','gambar'];

}
