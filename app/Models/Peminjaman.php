<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';

    protected $fillable = [
        'user_id',
        'buku_id',
        'durasi',
        'tanggal_pinjam',
        'tanggal_kembali',
        'biaya_sewa',
        'status'
    ];

    protected $casts = [
        'tanggal_pinjam' => 'date',
        'tanggal_kembali' => 'date',
        'durasi' => 'integer',
        'biaya_sewa' => 'integer',
    ];

    /**
     * Relasi ke User (Anggota yang meminjam)
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke Buku yang dipinjam
     */
    public function buku(): BelongsTo
    {
        return $this->belongsTo(Buku::class);
    }

    /**
     * Hitung biaya sewa berdasarkan durasi
     * - <= 3 hari = GRATIS
     * - > 3 hari = Rp 2.000/hari ekstra
     */
    public static function hitungBiaya($durasi)
    {
        if ($durasi <= 3) {
            return 0;
        }
        return ($durasi - 3) * 2000;
    }

    /**
     * Mendapatkan badge status untuk ditampilkan di view
     */
    public function getStatusBadgeAttribute()
    {
        return match($this->status) {
            'Menunggu Konfirmasi' => '<span class="badge bg-warning text-dark">Menunggu Konfirmasi</span>',
            'Sedang Dipinjam' => '<span class="badge bg-primary">Sedang Dipinjam</span>',
            'Sudah Dikembalikan' => '<span class="badge bg-success">Sudah Dikembalikan</span>',
            default => '<span class="badge bg-secondary">' . $this->status . '</span>',
        };
    }

    /**
     * Mendapatkan label biaya sewa
     */
    public function getBiayaLabelAttribute()
    {
        if ($this->biaya_sewa == 0) {
            return '<span class="text-success fw-bold">Gratis</span>';
        }
        return '<span class="fw-bold text-primary">Rp ' . number_format($this->biaya_sewa, 0, ',', '.') . '</span>';
    }

    /**
     * Cek apakah peminjaman sudah lewat tanggal kembali
     */
    public function isTerlambat()
    {
        if ($this->status == 'Sudah Dikembalikan') {
            return false;
        }
        return now()->greaterThan($this->tanggal_kembali);
    }

    /**
     * Mendapatkan denda keterlambatan (Rp 1.000/hari)
     */
    public function getDendaAttribute()
    {
        if (!$this->isTerlambat()) {
            return 0;
        }
        $hariTerlambat = now()->diffInDays($this->tanggal_kembali);
        return $hariTerlambat * 1000;
    }
}