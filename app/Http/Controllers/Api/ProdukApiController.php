<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Produk;
use App\Http\Resources\ProdukResource;

class ProdukApiController extends Controller
{
    public function index()
    {
        $produk = Produk::all();

        return ProdukResource::collection($produk);
    }
}