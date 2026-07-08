@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-info text-white">
                <h5 class="mb-0">
                    <i class="fas fa-info-circle"></i> Detail Peminjaman
                </h5>
            </div>

            <div class="card-body">
                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">ID Peminjaman</div>
                    <div class="col-md-8">#{{ str_pad($peminjaman->id, 4, '0', STR_PAD_LEFT) }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Buku</div>
                    <div class="col-md-8">
                        <strong>{{ $peminjaman->buku->judul }}</strong>
                        <br>
                        <small class="text-muted">Pengarang: {{ $peminjaman->buku->pengarang }}</small>
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Peminjam</div>
                    <div class="col-md-8">{{ $peminjaman->user->name }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Durasi</div>
                    <div class="col-md-8">{{ $peminjaman->durasi }} hari</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Tanggal Pinjam</div>
                    <div class="col-md-8">{{ $peminjaman->tanggal_pinjam->format('d M Y') }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Tanggal Kembali</div>
                    <div class="col-md-8">{{ $peminjaman->tanggal_kembali->format('d M Y') }}</div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Biaya Sewa</div>
                    <div class="col-md-8">
                        @if($peminjaman->biaya_sewa == 0)
                            <span class="text-success fw-bold">Gratis</span>
                        @else
                            <span class="fw-bold text-primary">
                                Rp {{ number_format($peminjaman->biaya_sewa, 0, ',', '.') }}
                            </span>
                        @endif
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-4 fw-bold">Status</div>
                    <div class="col-md-8">{!! $peminjaman->status_badge !!}</div>
                </div>

                <div class="mt-4">
                    <a href="{{ route('peminjaman.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection