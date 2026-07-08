@extends('layouts.app')

@section('title', 'Manajemen Peminjaman')

@section('content')

<h2 class="mb-4">
    <i class="fas fa-tasks"></i> Manajemen Peminjaman Buku
</h2>

{{-- PESAN SUKSES --}}
@if(session('success'))
    <div class="alert alert-success alert-dismissible fade show">
        <i class="fas fa-check-circle"></i> {{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif

<div class="card shadow-sm">
    <div class="card-body p-0 table-responsive">
        <table class="table table-bordered table-hover mb-0 align-middle">
            <thead class="table-dark">
                <tr>
                    <th>ID / Tanggal</th>
                    <th>Peminjam</th>
                    <th>Buku</th>
                    <th>Durasi</th>
                    <th>Biaya</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($peminjamans as $item)
                    <tr>
                        <td>
                            <strong>#{{ str_pad($item->id, 4, '0', STR_PAD_LEFT) }}</strong>
                            <br>
                            <small class="text-muted">
                                {{ $item->created_at->format('d M Y H:i') }}
                            </small>
                        </td>
                        <td>
                            <strong>{{ $item->user->name }}</strong>
                            <br>
                            <small class="text-muted">{{ $item->user->email }}</small>
                        </td>
                        <td>
                            <strong>{{ $item->buku->judul }}</strong>
                            <br>
                            <small class="text-muted">{{ $item->buku->pengarang }}</small>
                        </td>
                        <td>{{ $item->durasi }} hari</td>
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
                        <td style="min-width: 200px;">
                            <form action="{{ route('admin.peminjaman.update', $item->id) }}" 
                                  method="POST" 
                                  class="d-flex gap-2">
                                @csrf
                                @method('PUT')
                                
                                <select name="status" class="form-select form-select-sm">
                                    <option value="Menunggu Konfirmasi" 
                                        {{ $item->status == 'Menunggu Konfirmasi' ? 'selected' : '' }}>
                                        Menunggu Konfirmasi
                                    </option>
                                    <option value="Sedang Dipinjam" 
                                        {{ $item->status == 'Sedang Dipinjam' ? 'selected' : '' }}>
                                        Sedang Dipinjam
                                    </option>
                                    <option value="Sudah Dikembalikan" 
                                        {{ $item->status == 'Sudah Dikembalikan' ? 'selected' : '' }}>
                                        Sudah Dikembalikan
                                    </option>
                                </select>
                                
                                <button type="submit" class="btn btn-primary btn-sm">
                                    <i class="fas fa-sync"></i> Update
                                </button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-4 text-muted">
                            <i class="fas fa-inbox fa-2x d-block mb-2"></i>
                            Belum ada peminjaman buku.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

@endsection