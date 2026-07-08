@extends('layouts.app')

@section('title', 'Daftar Produk')

@section('content')

{{-- PESAN SUKSES --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- PESAN INFO --}}
@if(session('info'))
    <div class="alert alert-info alert-dismissible fade show">
        <i class="fas fa-info-circle"></i> {{ session('info') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

{{-- PESAN ERROR --}}
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="d-flex justify-content-between align-items-center mb-4 mt-2">
    <h1 class="h3 mb-0">
        <i class="fas fa-boxes"></i> Daftar Produk Tersedia
    </h1>

    <div>
        @auth
            @can('isAdminProduk')
                <a href="{{ route('produk.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> Tambah Produk Baru
                </a>

                <a href="{{ route('produk.cetak-pdf') }}" class="btn btn-danger">
                    <i class="fas fa-file-pdf"></i> Ekspor PDF
                </a>
            @endcan
        @endauth

        @guest
            <a href="{{ route('login') }}" class="btn btn-success">
                <i class="fas fa-sign-in-alt"></i> Login untuk Mengelola
            </a>
        @endguest
    </div>
</div>

{{-- CEK APAKAH ADA DATA --}}
@if($data_produk->count() > 0)

    <div class="row">
        @foreach($data_produk as $item)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">

                    {{-- TAMPILKAN GAMBAR --}}
                    @php
                        $gambarExists = $item->gambar && Storage::disk('public')->exists($item->gambar);
                    @endphp

                    @if($gambarExists)
                        <img src="{{ asset('storage/' . $item->gambar) }}"
                             alt="Gambar Produk: {{ $item->nama_produk }}"
                             class="card-img-top"
                             style="height:200px; object-fit:cover;">
                    @else
                        <img src="https://via.placeholder.com/300x200/cccccc/666666?text=Tidak+Ada+Gambar"
                             alt="Tidak ada gambar"
                             class="card-img-top"
                             style="height:200px; object-fit:cover;">
                    @endif

                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $item->nama_produk }}</h5>

                        <p class="text-success fw-bold fs-5">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </p>

                        <p class="card-text">{{ $item->deskripsi }}</p>

                        <p>
                            <i class="fas fa-box"></i>
                            <strong>Stok:</strong>
                            @if($item->stok > 0)
                                <span class="badge bg-success">{{ $item->stok }}</span>
                            @else
                                <span class="badge bg-danger">Habis</span>
                            @endif
                        </p>

                        {{-- TOMBOL AKSI --}}
                        @auth
                            @can('isAdminProduk')
                                <div class="mt-3 d-flex gap-2">
                                    <a href="{{ route('produk.edit', $item->id) }}"
                                       class="btn btn-warning btn-sm">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>

                                    <form action="{{ route('produk.destroy', $item->id) }}"
                                          method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Yakin ingin menghapus produk \"{{ $item->nama_produk }}\"?')">
                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            @endcan
                        @endauth

                        @guest
                            <div class="mt-3">
                                <span class="text-muted">
                                    <i class="fas fa-lock"></i> Login untuk mengelola produk
                                </span>
                            </div>
                        @endguest
                    </div>

                    {{-- FOOTER CARD --}}
                    <div class="card-footer text-muted">
                        <small>
                            <i class="fas fa-clock"></i>
                            Ditambahkan: {{ $item->created_at->format('d-m-Y H:i') }}
                        </small>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    {{-- STATISTIK PRODUK --}}
    <div class="row mt-4">
        <div class="col-md-3">
            <div class="card bg-primary text-white">
                <div class="card-body text-center">
                    <h5 class="mb-0">
                        <i class="fas fa-boxes"></i> Total Produk
                    </h5>
                    <h2 class="mb-0">{{ $data_produk->count() }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-success text-white">
                <div class="card-body text-center">
                    <h5 class="mb-0">
                        <i class="fas fa-check-circle"></i> Stok Tersedia
                    </h5>
                    <h2 class="mb-0">{{ $data_produk->sum('stok') }}</h2>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-warning text-dark">
                <div class="card-body text-center">
                    <h5 class="mb-0">
                        <i class="fas fa-tag"></i> Harga Tertinggi
                    </h5>
                    <h5 class="mb-0">
                        Rp {{ number_format($data_produk->max('harga'), 0, ',', '.') }}
                    </h5>
                </div>
            </div>
        </div>

        <div class="col-md-3">
            <div class="card bg-danger text-white">
                <div class="card-body text-center">
                    <h5 class="mb-0">
                        <i class="fas fa-exclamation-triangle"></i> Stok Habis
                    </h5>
                    <h2 class="mb-0">{{ $data_produk->where('stok', 0)->count() }}</h2>
                </div>
            </div>
        </div>
    </div>

@else
    <div class="alert alert-warning text-center">
        <i class="fas fa-exclamation-triangle"></i>
        <strong>Belum ada produk tersedia.</strong>
        <br>
        @auth
            @can('isAdminProduk')
                <a href="{{ route('produk.create') }}" class="btn btn-primary mt-2">
                    <i class="fas fa-plus"></i> Tambah Produk Sekarang
                </a>
            @endcan
        @endauth
    </div>
@endif

{{-- SCRIPT --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Auto dismiss alert setelah 5 detik
        setTimeout(function() {
            var alerts = document.querySelectorAll('.alert:not(.alert-permanent)');
            alerts.forEach(function(alert) {
                var closeButton = alert.querySelector('.btn-close');
                if (closeButton) {
                    closeButton.click();
                }
            });
        }, 5000);
    });
</script>

@endsection