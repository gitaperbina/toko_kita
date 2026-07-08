@extends('layouts.app')

@section('title', 'Form Peminjaman Buku')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                <h5 class="mb-0">
                    <i class="fas fa-book"></i> Form Peminjaman Buku
                </h5>
            </div>

            <div class="card-body">

                {{-- TAMPILKAN ERROR --}}
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- TAMPILKAN ERROR STOK --}}
                @if(session('error'))
                    <div class="alert alert-danger">
                        <i class="fas fa-exclamation-circle"></i> {{ session('error') }}
                    </div>
                @endif

                <form action="{{ route('peminjaman.store') }}" method="POST">
                    @csrf

                    {{-- PILIH BUKU --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-book"></i> Pilih Buku
                        </label>
                        <select name="buku_id" class="form-select" required>
                            <option value="">--- Pilih Buku ---</option>
                            @foreach($bukus as $buku)
                                <option value="{{ $buku->id }}" 
                                    {{ old('buku_id') == $buku->id ? 'selected' : '' }}>
                                    {{ $buku->judul }} - {{ $buku->pengarang }}
                                    (Stok: {{ $buku->stok }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    {{-- DURASI PINJAM --}}
                    <div class="mb-3">
                        <label class="form-label fw-bold">
                            <i class="fas fa-clock"></i> Durasi Peminjaman (Hari)
                        </label>
                        <input type="number" 
                               name="durasi" 
                               class="form-control" 
                               value="{{ old('durasi', 1) }}" 
                               min="1" 
                               max="30" 
                               required>
                        <small class="text-muted">
                            <i class="fas fa-info-circle"></i>
                            Peminjaman ≤ 3 hari GRATIS. 
                            Lebih dari 3 hari = Rp 2.000/hari ekstra.
                        </small>
                    </div>

                    {{-- INFO BIAYA --}}
                    <div class="alert alert-info">
                        <h6 class="mb-0">
                            <i class="fas fa-calculator"></i> 
                            <span id="biayaDisplay">Biaya: Rp 0 (Gratis)</span>
                        </h6>
                    </div>

                    {{-- TOMBOL --}}
                    <button type="submit" class="btn btn-success w-100 fw-bold">
                        <i class="fas fa-paper-plane"></i> Ajukan Peminjaman
                    </button>
                </form>

            </div>
        </div>
    </div>
</div>

{{-- SCRIPT KALKULASI BIAYA OTOMATIS --}}
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const durasiInput = document.querySelector('input[name="durasi"]');
        const biayaDisplay = document.getElementById('biayaDisplay');

        durasiInput.addEventListener('input', function() {
            const durasi = parseInt(this.value) || 0;
            let biaya = 0;

            if (durasi > 3) {
                biaya = (durasi - 3) * 2000;
            }

            if (biaya === 0) {
                biayaDisplay.textContent = '💰 Biaya: Rp 0 (Gratis)';
            } else {
                biayaDisplay.textContent = '💰 Biaya: Rp ' + 
                    biaya.toLocaleString('id-ID') + 
                    ' (Rp 2.000/hari ekstra)';
            }
        });
    });
</script>

@endsection