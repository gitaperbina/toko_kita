<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\MahasiswaController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\TentangController;
use App\Http\Controllers\Api\ProdukApiController;
use App\Http\Controllers\PeminjamanController; // ✅ TAMBAHAN
use App\Http\Controllers\ProfilController; // ✅ TAMBAHAN UNTUK PROFIL

/*
|--------------------------------------------------------------------------
| Halaman Awal
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect('/buku');
});

/*
|--------------------------------------------------------------------------
| Login & Logout
|--------------------------------------------------------------------------
*/

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate'])->name('authenticate');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

/*
|--------------------------------------------------------------------------
| Mahasiswa
|--------------------------------------------------------------------------
*/

Route::get('/mhsiswa', [MahasiswaController::class, 'index']);
Route::get('/mahasiswa/{nim}', [MahasiswaController::class, 'show']);
Route::get('/data-mahasiswa', [MahasiswaController::class, 'data']);

/*
|--------------------------------------------------------------------------
| Tentang
|--------------------------------------------------------------------------
*/

Route::get('/tentang', [TentangController::class, 'index']);

/*
|--------------------------------------------------------------------------
| Buku - Bisa Dilihat Semua Orang
|--------------------------------------------------------------------------
*/

Route::get('/buku', [BukuController::class, 'index'])->name('buku.index');

/*
|--------------------------------------------------------------------------
| Buku - Khusus Pustakawan
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:pustakawan'])->group(function () {

    Route::get('/buku/create', [BukuController::class, 'create'])->name('buku.create');
    Route::post('/buku', [BukuController::class, 'store'])->name('buku.store');
    Route::get('/buku/{id}/edit', [BukuController::class, 'edit'])->name('buku.edit');
    Route::put('/buku/{id}', [BukuController::class, 'update'])->name('buku.update');
    Route::delete('/buku/{id}', [BukuController::class, 'destroy'])->name('buku.destroy');

    Route::get('/buku/pdf', [BukuController::class, 'exportPdf'])
        ->name('buku.pdf');
});

/*
|--------------------------------------------------------------------------
| Produk - Bisa Dilihat Semua Orang
|--------------------------------------------------------------------------
*/

Route::get('/produk', [ProdukController::class, 'index'])
    ->name('produk.index');

/*
|--------------------------------------------------------------------------
| Customer Produk (TANPA EDIT & HAPUS)
|--------------------------------------------------------------------------
*/

Route::get('/customer-produk', [ProdukController::class, 'customer'])
    ->name('customer.produk');

/*
|--------------------------------------------------------------------------
| Produk - Khusus Admin Produk
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:admin_produk'])->group(function () {

    Route::get('/produk/create', [ProdukController::class, 'create'])
        ->name('produk.create');

    Route::post('/produk', [ProdukController::class, 'store'])
        ->name('produk.store');

    Route::get('/produk/{id}/edit', [ProdukController::class, 'edit'])
        ->name('produk.edit');

    Route::put('/produk/{id}', [ProdukController::class, 'update'])
        ->name('produk.update');

    Route::delete('/produk/{id}', [ProdukController::class, 'destroy'])
        ->name('produk.destroy');

    Route::get('/produk/cetak-pdf', [ProdukController::class, 'cetakPdf'])
        ->name('produk.cetak-pdf');
});

/*
|--------------------------------------------------------------------------
| PEMINJAMAN - UNTUK ANGGOTA (SEMUA USER YANG LOGIN)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Halaman riwayat peminjaman anggota
    Route::get('/peminjaman', [PeminjamanController::class, 'index'])
        ->name('peminjaman.index');

    // Form peminjaman baru
    Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])
        ->name('peminjaman.create');

    // Proses simpan peminjaman
    Route::post('/peminjaman', [PeminjamanController::class, 'store'])
        ->name('peminjaman.store');

    // Detail peminjaman
    Route::get('/peminjaman/{id}', [PeminjamanController::class, 'show'])
        ->name('peminjaman.show');
});

/*
|--------------------------------------------------------------------------
| PEMINJAMAN - KHUSUS PUSTAKAWAN (MANAJEMEN)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'role:pustakawan'])->group(function () {

    // Halaman manajemen peminjaman (admin)
    Route::get('/admin/peminjaman', [PeminjamanController::class, 'adminIndex'])
        ->name('admin.peminjaman');

    // Update status peminjaman
    Route::put('/admin/peminjaman/{id}', [PeminjamanController::class, 'updateStatus'])
        ->name('admin.peminjaman.update');
});

/*
|--------------------------------------------------------------------------
| PROFIL - TAMPILAN PROFIL PEMBUAT
|--------------------------------------------------------------------------
*/

// ✅ TAMBAHAN: Route untuk profil (tanpa middleware, bisa diakses semua orang)
Route::get('/profil', [ProfilController::class, 'index'])->name('profil.index');

/*
|--------------------------------------------------------------------------
| API Routes (untuk mobile/SPA)
|--------------------------------------------------------------------------
*/

Route::prefix('api')->group(function () {
    Route::get('/produk', [ProdukApiController::class, 'index']);
    Route::get('/produk/{id}', [ProdukApiController::class, 'show']);
});