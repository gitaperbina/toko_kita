@extends('layouts.app')

@section('title', 'Riwayat Peminjaman')

@section('content')

<div class="d-flex justify-content-between align-items-center mb-4">
    <h2 class="mb-0">
        <i class="fas fa-history"></i> Riwayat Peminjaman Saya
    </h2>
    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary">
        <i class="fas fa-plus"></i> Pinjam Buku
    </a>
</div>

{{-- PESAN SUKSES --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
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

<div class="card shadow-sm">
    <div class="card-body p-0">
        <table class="table table-hover mb-0">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Buku</th>
                    <th>Durasi</th>
                    <th>Tanggal Kembali</th>
                    <th>Biaya</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $item)
                    <tr>
                        <td>#{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</td>
                        <td>
                            <strong>{{ $item->buku->judul }}</strong>
                            <br>
                            <small class="text-muted">{{ $item->buku->pengarang }}</small>
                        </td>
                        <td>{{ $item->durasi }} hari</td>
                        <td>{{ $item->tanggal_kembali->format('d M Y') }}</td>
                        <td>
                            @if($item->biaya_sewa == 0)
                                <span class="text-success fw-bold">Gratis</span>
                            @else
                                <span class="fw-bold text-primary">
                                    Rp {{ number_format($item->biaya_sewa, 0, ',', '.') }}
                                </span>
                            @endif
                        </td>
                        <td>{!! $item->status_badge !!}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-4 text-muted">
                            <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                            Belum ada peminjaman buku.
                            <br>
                            <a href="{{ route('peminjaman.create') }}" class="btn btn-sm btn-primary mt-2">
                                <i class="fas fa-plus"></i> Pinjam Buku Sekarang
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

{{-- PAGINATION --}}
@if(isset($peminjamans) && method_exists($peminjamans, 'links'))
    <div class="d-flex justify-content-center mt-4">
        {{ $peminjamans->links() }}
    </div>
@endif

@endsection