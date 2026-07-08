@extends('layouts.app')

@section('title', 'Customer Produk')

@section('content')

<div class="container mt-4">
    <h2 class="mb-4">Daftar Produk</h2>

    <div class="row">
        @foreach($data_produk as $item)
            <div class="col-md-4 mb-4">
                <div class="card h-100 shadow-sm">

                    @if($item->gambar)
                        <img src="{{ asset('storage/'.$item->gambar) }}"
                             class="card-img-top"
                             alt="{{ $item->nama_produk }}"
                             style="height: 200px; object-fit: cover;">
                    @else
                        <img src="https://via.placeholder.com/300x200?text=Tidak+Ada+Foto"
                             class="card-img-top"
                             alt="No Image"
                             style="height: 200px; object-fit: cover;">
                    @endif

                    <div class="card-body">
                        <h5 class="card-title">{{ $item->nama_produk }}</h5>

                        <h6 class="text-muted">
                            Rp {{ number_format($item->harga, 0, ',', '.') }}
                        </h6>

                        <p>{{ $item->deskripsi }}</p>

                        <p>
                            <strong>Stok:</strong> {{ $item->stok }}
                        </p>

                        <!-- Tidak ada tombol Edit dan Hapus -->
                    </div>

                </div>
            </div>
        @endforeach
    </div>
</div>

@endsection