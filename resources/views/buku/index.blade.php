<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Buku</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    {{-- Tambahan Bootstrap dan Font Awesome (jika Vite tidak support) --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">

    <div class="card shadow">

        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">

            <h4 class="mb-0">
                <i class="fas fa-book"></i> Data Buku
            </h4>

            <div>

                @guest
                    <a href="{{ route('login') }}" class="btn btn-light btn-sm">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                @endguest

                @auth

                    <a href="{{ route('buku.pdf') }}" class="btn btn-success btn-sm">
                        <i class="fas fa-file-pdf"></i> Export PDF
                    </a>

                    @can('isPustakawan')
                        <a href="{{ route('buku.create') }}" class="btn btn-light btn-sm">
                            <i class="fas fa-plus"></i> Tambah Buku
                        </a>
                    @endcan

                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button class="btn btn-danger btn-sm">
                            <i class="fas fa-sign-out-alt"></i> Logout
                        </button>
                    </form>

                @endauth

            </div>

        </div>

        <div class="card-body">

            {{-- PESAN SELAMAT DATANG BERDASARKAN ROLE --}}
            @auth

                @if(Auth::user()->role == 'pustakawan')
                    <div class="alert alert-success alert-dismissible fade show">
                        <i class="fas fa-user-tie"></i>
                        Halo Pustakawan, <strong>{{ Auth::user()->name }}</strong> 👋
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @elseif(Auth::user()->role == 'anggota')
                    <div class="alert alert-info alert-dismissible fade show">
                        <i class="fas fa-user"></i>
                        Halo Anggota, <strong>{{ Auth::user()->name }}</strong> 👋
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

            @endauth

            {{-- PESAN SUKSES --}}
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show">
                    <i class="fas fa-check-circle"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- PESAN INFO --}}
            @if(session('info'))
                <div class="alert alert-info alert-dismissible fade show">
                    <i class="fas fa-info-circle"></i>
                    {{ session('info') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- PESAN ERROR --}}
            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show">
                    <i class="fas fa-exclamation-circle"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- CEK APAKAH ADA DATA --}}
            @if($bukus->count() > 0)

                <div class="row">

                    @foreach($bukus as $buku)

                        <div class="col-md-4 mb-4">

                            <div class="card shadow-sm h-100 p-3">

                                {{-- ✅ PERBAIKAN: CEK GAMBAR DENGAN Storage facade --}}
                                @php
                                    // Path lengkap ke gambar
                                    $imagePath = $buku->sampul_buku ?? null;
                                    
                                    // Cek apakah gambar ada di storage
                                    $imageExists = $imagePath && Storage::disk('public')->exists($imagePath);
                                    
                                    // Buat URL gambar
                                    $imageUrl = $imageExists ? asset('storage/' . $imagePath) : null;
                                @endphp

                                {{-- ✅ PERBAIKAN: TAMPILKAN GAMBAR --}}
                                @if($imageExists && $imageUrl)
                                    <img
                                        src="{{ $imageUrl }}"
                                        alt="Sampul Buku: {{ $buku->judul }}"
                                        class="card-img-top mb-3"
                                        style="height:250px; object-fit:cover; border-radius: 8px;"
                                        onerror="this.src='https://via.placeholder.com/300x250/cccccc/666666?text=Gambar+Error'">
                                @else
                                    <img
                                        src="https://via.placeholder.com/300x250/cccccc/666666?text=No+Cover"
                                        alt="Tidak ada sampul"
                                        class="card-img-top mb-3"
                                        style="height:250px; object-fit:cover; border-radius: 8px;">
                                @endif

                                <h3 class="fw-bold fs-4">
                                    {{ $buku->judul }}
                                </h3>

                                <h5 class="text-secondary">
                                    <i class="fas fa-user"></i> {{ $buku->pengarang }}
                                </h5>

                                <p class="mt-3 text-justify">
                                    {{ Str::limit($buku->sinopsis, 150) }}
                                    @if(strlen($buku->sinopsis) > 150)
                                        <span class="text-primary" style="cursor: pointer;" data-bs-toggle="tooltip" title="{{ $buku->sinopsis }}">
                                            <i class="fas fa-info-circle"></i> selengkapnya
                                        </span>
                                    @endif
                                </p>

                                <p>
                                    <i class="fas fa-calendar"></i>
                                    <strong>Tahun:</strong>
                                    {{ $buku->tahun ?? '-' }}
                                </p>

                                <p>
                                    <i class="fas fa-boxes"></i>
                                    <strong>Stok:</strong>
                                    @if(isset($buku->stok) && $buku->stok > 0)
                                        <span class="badge bg-success">{{ $buku->stok }}</span>
                                    @elseif(isset($buku->stok) && $buku->stok == 0)
                                        <span class="badge bg-danger">Habis</span>
                                    @else
                                        <span class="badge bg-secondary">Tidak tersedia</span>
                                    @endif
                                </p>

                                {{-- CEK ROLE DENGAN @can --}}
                                @can('isPustakawan')

                                    <div class="mt-3 d-flex gap-2">

                                        <a
                                            href="{{ route('buku.edit', $buku->id) }}"
                                            class="btn btn-warning btn-sm">
                                            <i class="fas fa-edit"></i> Edit
                                        </a>

                                        <form
                                            action="{{ route('buku.destroy', $buku->id) }}"
                                            method="POST"
                                            class="d-inline"
                                            onsubmit="return confirm('Yakin ingin menghapus buku \"{{ $buku->judul }}\"?')">

                                            @csrf
                                            @method('DELETE')

                                            <button
                                                type="submit"
                                                class="btn btn-danger btn-sm">
                                                <i class="fas fa-trash"></i> Hapus
                                            </button>

                                        </form>

                                    </div>

                                @endcan

                            </div>

                        </div>

                    @endforeach

                </div>

                {{-- PAGINATION (jika pakai) --}}
                @if($bukus instanceof \Illuminate\Pagination\LengthAwarePaginator)
                    <div class="d-flex justify-content-center mt-4">
                        {{ $bukus->links() }}
                    </div>
                @endif

            @else

                <div class="alert alert-warning text-center">
                    <i class="fas fa-exclamation-triangle"></i>
                    <strong>Data buku masih kosong.</strong>
                    <br>
                    @auth
                        @can('isPustakawan')
                            <a href="{{ route('buku.create') }}" class="btn btn-primary mt-2">
                                <i class="fas fa-plus"></i> Tambah Buku Sekarang
                            </a>
                        @endcan
                    @endauth
                </div>

            @endif

        </div>

        {{-- FOOTER INFORMASI --}}
        <div class="card-footer text-muted text-center">
            <small>
                <i class="fas fa-database"></i>
                Total Buku: {{ $bukus->count() }}
                @auth
                    | Login sebagai: <strong>{{ Auth::user()->name }}</strong> ({{ Auth::user()->role }})
                @endauth
            </small>
        </div>

    </div>

</div>

{{-- SCRIPT UNTUK BOOTSTRAP DAN TOOLTIP --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Aktifkan tooltip
    document.addEventListener('DOMContentLoaded', function() {
        var tooltipTriggerList = [].slice.call(document.querySelectorAll('[data-bs-toggle="tooltip"]'))
        var tooltipList = tooltipTriggerList.map(function (tooltipTriggerEl) {
            return new bootstrap.Tooltip(tooltipTriggerEl)
        })
    });

    // Auto dismiss alert setelah 5 detik
    document.addEventListener('DOMContentLoaded', function() {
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

</body>
</html>