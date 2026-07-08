<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>@yield('title', 'Toko Buku Kita')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        /* Navbar Hitam */
        .navbar-dark-custom {
            background-color: #000000 !important;
            box-shadow: 0 2px 10px rgba(0,0,0,0.3);
        }
        
        .navbar-dark-custom .navbar-brand {
            font-weight: bold;
            font-size: 1.5rem;
            color: #ffffff !important;
        }
        
        .navbar-dark-custom .navbar-brand i {
            color: #0D6EFD;
            margin-right: 10px;
        }
        
        .navbar-dark-custom .nav-link {
            color: #ffffff !important;
            font-weight: 500;
            padding: 10px 20px;
            transition: all 0.3s ease;
            border-radius: 8px;
        }
        
        .navbar-dark-custom .nav-link:hover {
            background-color: rgba(255,255,255,0.1);
            color: #0D6EFD !important;
        }
        
        .navbar-dark-custom .nav-link i {
            margin-right: 8px;
        }
        
        .navbar-dark-custom .nav-link.active {
            color: #0D6EFD !important;
            background-color: rgba(13, 110, 253, 0.15);
        }
        
        .book-cover {
            width: 100px;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
        }
        
        .book-cover-sm {
            width: 60px;
            height: 90px;
            object-fit: cover;
            border-radius: 4px;
        }
    </style>
</head>
<body>
    {{-- NAVBAR HITAM DENGAN MENU PRODUK, BUKU, PINJAMAN --}}
    <nav class="navbar navbar-expand-lg navbar-dark-custom">
        <div class="container">
            <a class="navbar-brand" href="{{ route('buku.index') }}">
                <i class="fas fa-store"></i> Toko Buku Kita
            </a>
            
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto">
                    {{-- MENU PRODUK --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('produk.*') ? 'active' : '' }}" 
                           href="{{ route('produk.index') }}">
                            <i class="fas fa-box"></i> Produk
                        </a>
                    </li>
                    
                    {{-- MENU BUKU --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('buku.*') ? 'active' : '' }}" 
                           href="{{ route('buku.index') }}">
                            <i class="fas fa-book"></i> Buku
                        </a>
                    </li>
                    
                    {{-- MENU PINJAMAN --}}
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}" 
                           href="{{ route('peminjaman.index') }}">
                            <i class="fas fa-hand-holding-heart"></i> Pinjaman
                        </a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                <i class="fas fa-check-circle"></i> {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger alert-dismissible fade show">
                <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @if(session('info'))
            <div class="alert alert-info alert-dismissible fade show">
                <i class="fas fa-info-circle"></i> {{ session('info') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        @yield('content')
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    
    @stack('scripts')
</body>
</html>