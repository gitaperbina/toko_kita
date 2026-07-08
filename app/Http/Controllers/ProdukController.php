<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Storage;
use Illuminate\Http\Request;
use App\Models\Produk;
use Barryvdh\DomPDF\Facade\Pdf;

class ProdukController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Menampilkan Semua Produk
    |--------------------------------------------------------------------------
    */
    public function index()
    {
        $data_produk = Produk::all();

        return view('produk.index', compact('data_produk'));
    }

    /*
    |--------------------------------------------------------------------------
    | Form Tambah Produk
    |--------------------------------------------------------------------------
    */
    public function create()
    {
        return view('produk.create');
    }

    /*
    |--------------------------------------------------------------------------
    | Simpan Produk Baru
    |--------------------------------------------------------------------------
    */
    public function store(Request $request)
    {
        // 1. Validasi Input
        $validatedData = $request->validate([
            'nama_produk' => 'required|min:3|max:255',
            'harga'       => 'required|numeric|min:0',
            'deskripsi'   => 'nullable|string',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpeg,png,jpg|max:2048'
        ]);

        // 2. Cek apakah ada file gambar yang diupload
        if ($request->hasFile('gambar')) {
            // Simpan file ke storage/app/public/produk
            $path = $request->file('gambar')->store('produk', 'public');
            $validatedData['gambar'] = $path;
        }

        // 3. Simpan ke database
        Produk::create($validatedData);

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk "' . $request->nama_produk . '" berhasil ditambahkan!');
    }

    /*
    |--------------------------------------------------------------------------
    | Form Edit Produk
    |--------------------------------------------------------------------------
    */
    public function edit($id)
    {
        $produk = Produk::findOrFail($id);

        return view('produk.edit', compact('produk'));
    }

    /*
    |--------------------------------------------------------------------------
    | Update Produk (DIPERBAIKI)
    |--------------------------------------------------------------------------
    */
    public function update(Request $request, $id)
    {
        // 1. Cari data produk
        $produk = Produk::findOrFail($id);

        // 2. Validasi input
        $request->validate([
            'nama_produk' => 'required|string|min:3|max:255',
            'harga'       => 'required|numeric|min:0',
            'deskripsi'   => 'nullable|string',
            'stok'        => 'required|integer|min:0',
            'gambar'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048'
        ]);

        // 3. Siapkan data yang akan diupdate
        $data = [
            'nama_produk' => $request->nama_produk,
            'harga'       => $request->harga,
            'deskripsi'   => $request->deskripsi,
            'stok'        => $request->stok
        ];

        // 4. Handle upload gambar baru
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
                Storage::disk('public')->delete($produk->gambar);
            }

            // Upload gambar baru
            $path = $request->file('gambar')->store('produk', 'public');
            $data['gambar'] = $path;
        }

        // 5. Update data
        $produk->update($data);

        // 6. Redirect dengan pesan sukses
        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk "' . $produk->nama_produk . '" berhasil diperbarui!');
    }

    /*
    |--------------------------------------------------------------------------
    | Hapus Produk (DIPERBAIKI)
    |--------------------------------------------------------------------------
    */
    public function destroy($id)
    {
        // 1. Cari data produk
        $produk = Produk::findOrFail($id);

        // 2. Hapus gambar jika ada
        if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }

        // 3. Hapus data dari database
        $produk->delete();

        // 4. Redirect dengan pesan sukses
        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk "' . $produk->nama_produk . '" berhasil dihapus!');
    }

    /*
    |--------------------------------------------------------------------------
    | Cetak PDF (DIPERBAIKI)
    |--------------------------------------------------------------------------
    */
    public function cetakPdf()
    {
        // Mengambil semua data produk
        $data_produk = Produk::all();

        // Cek apakah ada data
        if ($data_produk->count() == 0) {
            return redirect()
                ->route('produk.index')
                ->with('error', 'Tidak ada data produk untuk dicetak!');
        }

        // Memuat view PDF dan mengirim data produk
        $pdf = Pdf::loadView('produk.pdf', compact('data_produk'));

        // Download PDF
        return $pdf->download('Laporan-Inventaris-TokoKita-' . date('Y-m-d') . '.pdf');

        // Jika ingin preview di browser:
        // return $pdf->stream('Laporan-Inventaris-TokoKita.pdf');
    }

    /*
    |--------------------------------------------------------------------------
    | Tampilan Customer (DIPERBAIKI)
    |--------------------------------------------------------------------------
    */
    public function customer()
    {
        $data_produk = Produk::all();

        return view('customer.index', compact('data_produk'));
    }

    /*
    |--------------------------------------------------------------------------
    | TAMBAHAN: Menampilkan Detail Produk (BARU)
    |--------------------------------------------------------------------------
    */
    public function show($id)
    {
        $produk = Produk::findOrFail($id);

        return view('produk.show', compact('produk'));
    }

    /*
    |--------------------------------------------------------------------------
    | TAMBAHAN: Search Produk (BARU)
    |--------------------------------------------------------------------------
    */
    public function search(Request $request)
    {
        $keyword = $request->input('keyword');

        $data_produk = Produk::where('nama_produk', 'LIKE', "%{$keyword}%")
            ->orWhere('deskripsi', 'LIKE', "%{$keyword}%")
            ->get();

        return view('produk.index', compact('data_produk'));
    }

    /*
    |--------------------------------------------------------------------------
    | TAMBAHAN: Filter Produk Berdasarkan Stok (BARU)
    |--------------------------------------------------------------------------
    */
    public function filterByStock($status)
    {
        if ($status == 'tersedia') {
            $data_produk = Produk::where('stok', '>', 0)->get();
        } elseif ($status == 'habis') {
            $data_produk = Produk::where('stok', 0)->get();
        } else {
            $data_produk = Produk::all();
        }

        return view('produk.index', compact('data_produk'));
    }

    /*
    |--------------------------------------------------------------------------
    | TAMBAHAN: Restore Produk yang Dihapus (BARU)
    |--------------------------------------------------------------------------
    */
    public function restore($id)
    {
        $produk = Produk::withTrashed()->findOrFail($id);
        $produk->restore();

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk "' . $produk->nama_produk . '" berhasil dipulihkan!');
    }

    /*
    |--------------------------------------------------------------------------
    | TAMBAHAN: Hapus Permanen Produk (BARU)
    |--------------------------------------------------------------------------
    */
    public function forceDelete($id)
    {
        $produk = Produk::withTrashed()->findOrFail($id);

        // Hapus gambar jika ada
        if ($produk->gambar && Storage::disk('public')->exists($produk->gambar)) {
            Storage::disk('public')->delete($produk->gambar);
        }

        $produk->forceDelete();

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk "' . $produk->nama_produk . '" berhasil dihapus permanen!');
    }

    /*
    |--------------------------------------------------------------------------
    | TAMBAHAN: Update Stok Produk (BARU)
    |--------------------------------------------------------------------------
    */
    public function updateStock(Request $request, $id)
    {
        $produk = Produk::findOrFail($id);

        $request->validate([
            'stok' => 'required|integer|min:0'
        ]);

        $produk->stok = $request->stok;
        $produk->save();

        return redirect()
            ->route('produk.index')
            ->with('success', 'Stok produk "' . $produk->nama_produk . '" berhasil diperbarui!');
    }

    /*
    |--------------------------------------------------------------------------
    | TAMBAHAN: Export Excel (BARU)
    |--------------------------------------------------------------------------
    */
    public function exportExcel()
    {
        $data_produk = Produk::all();

        // Menggunakan library Excel jika sudah diinstall
        // return Excel::download(new ProdukExport, 'produk.xlsx');

        return redirect()
            ->route('produk.index')
            ->with('info', 'Fitur export Excel akan segera tersedia!');
    }

    /*
    |--------------------------------------------------------------------------
    | TAMBAHAN: Produk Terbaru (BARU)
    |--------------------------------------------------------------------------
    */
    public function terbaru()
    {
        $data_produk = Produk::orderBy('created_at', 'desc')->take(5)->get();

        return view('produk.index', compact('data_produk'));
    }

    /*
    |--------------------------------------------------------------------------
    | TAMBAHAN: Produk Termahal (BARU)
    |--------------------------------------------------------------------------
    */
    public function termahal()
    {
        $data_produk = Produk::orderBy('harga', 'desc')->take(5)->get();

        return view('produk.index', compact('data_produk'));
    }

    /*
    |--------------------------------------------------------------------------
    | TAMBAHAN: Produk Termurah (BARU)
    |--------------------------------------------------------------------------
    */
    public function termurah()
    {
        $data_produk = Produk::orderBy('harga', 'asc')->take(5)->get();

        return view('produk.index', compact('data_produk'));
    }

    /*
    |--------------------------------------------------------------------------
    | TAMBAHAN: Total Produk (BARU)
    |--------------------------------------------------------------------------
    */
    public function total()
    {
        $total = Produk::count();
        $totalStok = Produk::sum('stok');
        $totalHarga = Produk::sum('harga');

        return response()->json([
            'total_produk' => $total,
            'total_stok' => $totalStok,
            'total_harga' => $totalHarga,
        ]);
    }

    /*
    |--------------------------------------------------------------------------
    | TAMBAHAN: Produk dengan Stok Rendah (BARU)
    |--------------------------------------------------------------------------
    */
    public function stokRendah()
    {
        $data_produk = Produk::where('stok', '>', 0)
            ->where('stok', '<', 5)
            ->get();

        return view('produk.index', compact('data_produk'));
    }
}