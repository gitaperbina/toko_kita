<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    use HasFactory;

    protected $table = 'bukus';

    protected $fillable = [
        'judul',
        'pengarang',
        'tahun',
        'sinopsis',
        'stok',
        'sampul_buku',
    ];

    protected $casts = [
        'tahun' => 'integer',
        'stok' => 'integer',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Optional: Accessor for formatted stok
    public function getStokFormattedAttribute()
    {
        return $this->stok . ' buku';
    }

    // Optional: Scope for books with stock
    public function scopeInStock($query)
    {
        return $query->where('stok', '>', 0);
    }

    // Optional: Scope for out of stock books
    public function scopeOutOfStock($query)
    {
        return $query->where('stok', '=', 0);
    }
}