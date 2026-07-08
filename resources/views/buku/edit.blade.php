<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Buku</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0-beta3/css/all.min.css">
</head>
<body class="bg-light">

<div class="container mt-5">
    <div class="card shadow col-md-8 mx-auto">

        <div class="card-header bg-warning text-white">
            <h4>
                <i class="fas fa-edit"></i> Edit Buku
            </h4>
        </div>

        <div class="card-body">

            {{-- TAMPILKAN ERROR VALIDASI --}}
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show">
                    <strong><i class="fas fa-exclamation-circle"></i> Terjadi kesalahan:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            {{-- FORM EDIT --}}
            <form action="{{ route('buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                {{-- JUDUL BUKU --}}
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-heading"></i> Judul Buku <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
                        name="judul"
                        value="{{ old('judul', $buku->judul) }}"
                        class="form-control @error('judul') is-invalid @enderror"
                        placeholder="Masukkan judul buku"
                        required>

                    @error('judul')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- PENGARANG --}}
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-user"></i> Pengarang <span class="text-danger">*</span>
                    </label>
                    <input
                        type="text"
                        name="pengarang"
                        value="{{ old('pengarang', $buku->pengarang) }}"
                        class="form-control @error('pengarang') is-invalid @enderror"
                        placeholder="Masukkan nama pengarang"
                        required>

                    @error('pengarang')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- TAHUN TERBIT --}}
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-calendar"></i> Tahun Terbit
                    </label>
                    <input
                        type="number"
                        name="tahun"
                        value="{{ old('tahun', $buku->tahun) }}"
                        class="form-control @error('tahun') is-invalid @enderror"
                        placeholder="Masukkan tahun terbit"
                        min="1900"
                        max="{{ date('Y') }}">

                    @error('tahun')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- SINOPSIS --}}
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-align-left"></i> Sinopsis <span class="text-danger">*</span>
                    </label>
                    <textarea
                        name="sinopsis"
                        rows="4"
                        class="form-control @error('sinopsis') is-invalid @enderror"
                        placeholder="Masukkan sinopsis buku"
                        required>{{ old('sinopsis', $buku->sinopsis) }}</textarea>

                    @error('sinopsis')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- STOK BUKU --}}
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-boxes"></i> Stok Buku <span class="text-danger">*</span>
                    </label>
                    <input
                        type="number"
                        name="stok"
                        value="{{ old('stok', $buku->stok ?? 1) }}"
                        class="form-control @error('stok') is-invalid @enderror"
                        placeholder="Masukkan jumlah stok"
                        min="0"
                        required>

                    @error('stok')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- SAMPUL BUKU --}}
                <div class="mb-3">
                    <label class="form-label">
                        <i class="fas fa-image"></i> Sampul Buku
                    </label>

                    {{-- Tampilkan sampul lama jika ada --}}
                    @php
                        $gambarExists = $buku->sampul_buku && Storage::disk('public')->exists($buku->sampul_buku);
                    @endphp

                    @if($gambarExists)
                        <div class="mb-2" id="gambar-lama-container">
                            <img src="{{ asset('storage/' . $buku->sampul_buku) }}"
                                 alt="Sampul Buku: {{ $buku->judul }}"
                                 width="150"
                                 class="img-thumbnail"
                                 id="gambar-lama">
                            <br>
                            <small class="text-muted">
                                <i class="fas fa-file"></i> File: {{ basename($buku->sampul_buku) }}
                            </small>
                        </div>
                    @elseif($buku->sampul_buku)
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle"></i>
                            File sampul tidak ditemukan di server.
                        </div>
                    @endif

                    {{-- Container untuk preview gambar baru --}}
                    <div id="preview-container" class="mb-2" style="display: none;">
                        <img id="preview-gambar"
                             src="#"
                             alt="Preview Gambar Baru"
                             width="150"
                             class="img-thumbnail">
                        <br>
                        <small class="text-success">
                            <i class="fas fa-check-circle"></i> Gambar baru akan diupload
                        </small>
                    </div>

                    {{-- Input upload sampul baru --}}
                    <input
                        type="file"
                        name="sampul_buku"
                        class="form-control @error('sampul_buku') is-invalid @enderror"
                        accept="image/*"
                        id="input-gambar">

                    <small class="text-muted">
                        <i class="fas fa-info-circle"></i>
                        Kosongkan jika tidak ingin mengganti sampul.
                        <br>Format: JPG, JPEG, PNG (Max 2MB)
                    </small>

                    @error('sampul_buku')
                        <div class="invalid-feedback">
                            {{ $message }}
                        </div>
                    @enderror
                </div>

                {{-- TOMBOL --}}
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-warning">
                        <i class="fas fa-save"></i> Update
                    </button>

                    <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>

            </form>

        </div>

        {{-- FOOTER --}}
        <div class="card-footer text-muted">
            <small>
                <i class="fas fa-info-circle"></i>
                Field dengan tanda <span class="text-danger">*</span> wajib diisi
            </small>
        </div>

    </div>
</div>

{{-- SCRIPT BOOTSTRAP --}}
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>

{{-- SCRIPT UNTUK PREVIEW GAMBAR SEBELUM UPLOAD --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        // Preview gambar sebelum upload
        const fileInput = document.getElementById('input-gambar');
        const previewContainer = document.getElementById('preview-container');
        const previewImg = document.getElementById('preview-gambar');
        const gambarLamaContainer = document.getElementById('gambar-lama-container');

        if (fileInput) {
            fileInput.addEventListener('change', function(e) {
                const file = e.target.files[0];

                if (file) {
                    // Validasi file
                    const validTypes = ['image/jpeg', 'image/jpg', 'image/png'];
                    const maxSize = 2 * 1024 * 1024; // 2MB

                    if (!validTypes.includes(file.type)) {
                        alert('Format gambar harus JPG, JPEG, atau PNG!');
                        this.value = '';
                        previewContainer.style.display = 'none';
                        return;
                    }

                    if (file.size > maxSize) {
                        alert('Ukuran gambar maksimal 2MB!');
                        this.value = '';
                        previewContainer.style.display = 'none';
                        return;
                    }

                    // Tampilkan preview
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        previewImg.src = event.target.result;
                        previewContainer.style.display = 'block';

                        // Sembunyikan gambar lama jika ada
                        if (gambarLamaContainer) {
                            gambarLamaContainer.style.display = 'none';
                        }
                    };
                    reader.readAsDataURL(file);
                } else {
                    // Jika tidak ada file, sembunyikan preview
                    previewContainer.style.display = 'none';
                    if (gambarLamaContainer) {
                        gambarLamaContainer.style.display = 'block';
                    }
                }
            });
        }

        // Auto dismiss alert setelah 5 detik
        setTimeout(function() {
            const alerts = document.querySelectorAll('.alert-dismissible');
            alerts.forEach(function(alert) {
                const closeButton = alert.querySelector('.btn-close');
                if (closeButton) {
                    closeButton.click();
                }
            });
        }, 5000);
    });
</script>

</body>
</html>