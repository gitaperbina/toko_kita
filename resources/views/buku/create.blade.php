@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
<div class="card">
    <div class="card-header bg-success text-white">
        <h5 class="mb-0">
            <i class="fas fa-plus-circle"></i> Tambah Buku Baru
        </h5>
    </div>
    <div class="card-body">
        <!-- Tampilkan semua error -->
        @if($errors->any())
            <div class="alert alert-danger alert-dismissible fade show">
                <h6><i class="fas fa-exclamation-circle"></i> Terjadi kesalahan:</h6>
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('buku.store') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="row">
                <!-- Judul -->
                <div class="col-md-6 mb-3">
                    <label for="judul" class="form-label">
                        Judul Buku <span class="text-danger">*</span>
                    </label>
                    <input type="text" 
                           class="form-control @error('judul') is-invalid @enderror" 
                           id="judul" 
                           name="judul" 
                           value="{{ old('judul') }}" 
                           placeholder="Masukkan judul buku"
                           required>
                    @error('judul')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Pengarang -->
                <div class="col-md-6 mb-3">
                    <label for="pengarang" class="form-label">
                        Pengarang <span class="text-danger">*</span>
                    </label>
                    <input type="text" 
                           class="form-control @error('pengarang') is-invalid @enderror" 
                           id="pengarang" 
                           name="pengarang" 
                           value="{{ old('pengarang', 'Gita') }}" 
                           placeholder="Masukkan nama pengarang"
                           required>
                    @error('pengarang')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Tahun -->
                <div class="col-md-6 mb-3">
                    <label for="tahun" class="form-label">
                        Tahun Terbit <span class="text-danger">*</span>
                    </label>
                    <input type="number" 
                           class="form-control @error('tahun') is-invalid @enderror" 
                           id="tahun" 
                           name="tahun" 
                           value="{{ old('tahun', '2006') }}" 
                           min="1000" 
                           max="{{ date('Y') }}"
                           placeholder="Contoh: 2006"
                           required>
                    @error('tahun')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Stok -->
                <div class="col-md-6 mb-3">
                    <label for="stok" class="form-label">
                        Stok Buku <span class="text-danger">*</span>
                    </label>
                    <input type="number" 
                           class="form-control @error('stok') is-invalid @enderror" 
                           id="stok" 
                           name="stok" 
                           value="{{ old('stok', '29') }}" 
                           min="0"
                           placeholder="Masukkan jumlah stok"
                           required>
                    @error('stok')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Sinopsis -->
                <div class="col-12 mb-3">
                    <label for="sinopsis" class="form-label">
                        Sinopsis <span class="text-danger">*</span>
                    </label>
                    <textarea class="form-control @error('sinopsis') is-invalid @enderror" 
                              id="sinopsis" 
                              name="sinopsis" 
                              rows="4"
                              placeholder="Masukkan sinopsis buku"
                              required>{{ old('sinopsis', 'mama ini arahnya kemana') }}</textarea>
                    @error('sinopsis')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Sampul Buku -->
                <div class="col-12 mb-3">
                    <label for="sampul_buku" class="form-label">Sampul Buku</label>
                    <input type="file" 
                           class="form-control @error('sampul_buku') is-invalid @enderror" 
                           id="sampul_buku" 
                           name="sampul_buku" 
                           accept=".jpg,.jpeg,.png">
                    <small class="form-text text-muted">
                        Format: JPG, JPEG, PNG (Max 2MB)
                    </small>
                    @error('sampul_buku')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <!-- Preview -->
                <div class="col-12 mb-3" id="preview-container" style="display: none;">
                    <label class="form-label">Preview Sampul</label>
                    <div>
                        <img id="image-preview" src="#" alt="Preview" 
                             style="max-width: 200px; max-height: 300px; border: 1px solid #ddd; padding: 5px; border-radius: 8px;">
                    </div>
                </div>

                <!-- Buttons -->
                <div class="col-12">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="{{ route('buku.index') }}" class="btn btn-secondary">
                        <i class="fas fa-times"></i> Batal
                    </a>
                </div>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    // Preview image
    document.getElementById('sampul_buku').addEventListener('change', function(e) {
        const previewContainer = document.getElementById('preview-container');
        const imagePreview = document.getElementById('image-preview');
        
        if (this.files && this.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                imagePreview.src = e.target.result;
                previewContainer.style.display = 'block';
            }
            reader.readAsDataURL(this.files[0]);
        } else {
            previewContainer.style.display = 'none';
        }
    });
</script>
@endpush
@endsection