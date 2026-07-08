<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PeminjamanController extends Controller
{
    /*
    |========================================================
    | BAGIAN 1: FITUR ANGGOTA (CUSTOMER)
    |========================================================
    */

    /**
     * Menampilkan riwayat peminjaman milik anggota itu sendiri
     */
    public function index()
    {
        $peminjamans = Peminjaman::where('user_id', Auth::id())
            ->with('buku')
            ->latest()
            ->get();

        return view('peminjaman.index', compact('peminjamans'));
    }

    /**
     * Menampilkan form peminjaman baru
     */
    public function create()
    {
        // Ambil semua buku yang tersedia (stok > 0)
        $bukus = Buku::where('stok', '>', 0)->get();
        return view('peminjaman.create', compact('bukus'));
    }

    /**
     * Memproses kalkulasi dan menyimpan peminjaman ke database
     */
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'durasi' => 'required|integer|min:1|max:30',
        ]);

        // 2. Cek ketersediaan buku
        $buku = Buku::findOrFail($request->buku_id);
        
        // Hitung berapa buku yang sedang dipinjam
        $dipinjam = Peminjaman::where('buku_id', $buku->id)
            ->whereIn('status', ['Menunggu Konfirmasi', 'Sedang Dipinjam'])
            ->count();

        if (($buku->stok - $dipinjam) <= 0) {
            return redirect()->back()
                ->with('error', 'Maaf, stok buku "' . $buku->judul . '" sedang habis!');
        }

        // 3. Kalkulasi biaya sewa
        $durasi = (int) $request->durasi; // ← CAST KE INTEGER
        
        if ($durasi <= 3) {
            $biaya = 0; // Gratis
        } else {
            $biaya = ($durasi - 3) * 2000; // Rp 2.000 per hari ekstra
        }

        // 4. Hitung tanggal kembali
        $tanggalKembali = now()->addDays($durasi);

        // 5. Simpan ke database
        Peminjaman::create([
            'user_id' => Auth::id(),
            'buku_id' => $request->buku_id,
            'durasi' => $durasi,
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_kembali' => $tanggalKembali->toDateString(),
            'biaya_sewa' => $biaya,
            'status' => 'Menunggu Konfirmasi',
        ]);

        // 6. Kurangi stok buku
        $buku->stok -= 1;
        $buku->save();

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman buku "' . $buku->judul . '" berhasil diajukan! Menunggu konfirmasi pustakawan.');
    }

    /*
    |========================================================
    | BAGIAN 2: FITUR PUSTAKAWAN (ADMIN)
    |========================================================
    */

    /**
     * Menampilkan seluruh peminjaman dari semua anggota
     */
    public function adminIndex()
    {
        $peminjamans = Peminjaman::with(['user', 'buku'])
            ->latest()
            ->get();

        return view('peminjaman.admin', compact('peminjamans'));
    }

    /**
     * Mengubah status peminjaman
     */
    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:Menunggu Konfirmasi,Sedang Dipinjam,Sudah Dikembalikan'
        ]);

        $peminjaman = Peminjaman::findOrFail($id);
        $oldStatus = $peminjaman->status;
        
        $peminjaman->update([
            'status' => $request->status
        ]);

        // Jika status berubah menjadi 'Sudah Dikembalikan', tambah stok buku
        if ($request->status == 'Sudah Dikembalikan' && $oldStatus != 'Sudah Dikembalikan') {
            $buku = Buku::find($peminjaman->buku_id);
            if ($buku) {
                $buku->stok += 1;
                $buku->save();
            }
        }

        return redirect()->back()
            ->with('success', 'Status peminjaman berhasil diperbarui menjadi "' . $request->status . '"!');
    }

    /**
     * Menampilkan detail peminjaman
     */
    public function show($id)
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])->findOrFail($id);
        
        // Cek apakah user yang mengakses adalah pemilik atau pustakawan
        if (Auth::id() != $peminjaman->user_id && !Auth::user()->isPustakawan()) {
            abort(403, 'Anda tidak memiliki akses!');
        }

        return view('peminjaman.show', compact('peminjaman'));
    }

    /*
    |========================================================
    | TAMBAHAN: FITUR PEMINJAMAN (BARU)
    |========================================================
    */

    /**
     * Menampilkan semua peminjaman yang sedang berlangsung
     */
    public function aktif()
    {
        $peminjamans = Peminjaman::with(['user', 'buku'])
            ->whereIn('status', ['Menunggu Konfirmasi', 'Sedang Dipinjam'])
            ->latest()
            ->get();

        return view('peminjaman.admin', compact('peminjamans'));
    }

    /**
     * Menampilkan semua peminjaman yang sudah selesai
     */
    public function selesai()
    {
        $peminjamans = Peminjaman::with(['user', 'buku'])
            ->where('status', 'Sudah Dikembalikan')
            ->latest()
            ->get();

        return view('peminjaman.admin', compact('peminjamans'));
    }

    /**
     * Menampilkan peminjaman berdasarkan user
     */
    public function userPeminjaman($userId)
    {
        $peminjamans = Peminjaman::with(['user', 'buku'])
            ->where('user_id', $userId)
            ->latest()
            ->get();

        return view('peminjaman.index', compact('peminjamans'));
    }

    /**
     * Membatalkan peminjaman (hanya jika status masih Menunggu Konfirmasi)
     */
    public function cancel($id)
    {
        $peminjaman = Peminjaman::findOrFail($id);

        // Cek apakah user yang mengakses adalah pemilik
        if (Auth::id() != $peminjaman->user_id && !Auth::user()->isPustakawan()) {
            abort(403, 'Anda tidak memiliki akses!');
        }

        // Cek apakah status masih Menunggu Konfirmasi
        if ($peminjaman->status != 'Menunggu Konfirmasi') {
            return redirect()->back()
                ->with('error', 'Peminjaman tidak dapat dibatalkan karena sudah diproses!');
        }

        // Kembalikan stok buku
        $buku = Buku::find($peminjaman->buku_id);
        if ($buku) {
            $buku->stok += 1;
            $buku->save();
        }

        $peminjaman->delete();

        return redirect()->route('peminjaman.index')
            ->with('success', 'Peminjaman berhasil dibatalkan!');
    }

    /**
     * Menampilkan laporan peminjaman (untuk pustakawan)
     */
    public function laporan()
    {
        $totalPeminjaman = Peminjaman::count();
        $totalAktif = Peminjaman::whereIn('status', ['Menunggu Konfirmasi', 'Sedang Dipinjam'])->count();
        $totalSelesai = Peminjaman::where('status', 'Sudah Dikembalikan')->count();
        $totalPendapatan = Peminjaman::where('status', 'Sudah Dikembalikan')->sum('biaya_sewa');

        return view('peminjaman.laporan', compact(
            'totalPeminjaman',
            'totalAktif',
            'totalSelesai',
            'totalPendapatan'
        ));
    }

    /**
     * Mendapatkan total peminjaman (untuk API)
     */
    public function totalPeminjaman()
    {
        $total = Peminjaman::count();
        $aktif = Peminjaman::whereIn('status', ['Menunggu Konfirmasi', 'Sedang Dipinjam'])->count();
        $selesai = Peminjaman::where('status', 'Sudah Dikembalikan')->count();

        return response()->json([
            'total' => $total,
            'aktif' => $aktif,
            'selesai' => $selesai,
        ]);
    }

    /**
     * Mendapatkan peminjaman user saat ini (untuk API)
     */
    public function myPeminjaman()
    {
        $peminjamans = Peminjaman::where('user_id', Auth::id())
            ->with('buku')
            ->latest()
            ->get();

        return response()->json($peminjamans);
    }
}