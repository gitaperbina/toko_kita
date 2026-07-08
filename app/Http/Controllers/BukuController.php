<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Validator;
use PDF; // ✅ Tambahkan ini untuk DomPDF

class BukuController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        $bukus = Buku::query()
            ->when($search, function ($query, $search) {
                return $query->where('judul', 'LIKE', "%{$search}%")
                            ->orWhere('pengarang', 'LIKE', "%{$search}%");
            })
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        // ✅ DEBUG: Cek data pertama
        if ($bukus->count() > 0) {
            $firstBuku = $bukus->first();
            
            // Log untuk debugging
            \Log::info('DEBUG BUKU:', [
                'judul' => $firstBuku->judul,
                'sampul_buku' => $firstBuku->sampul_buku,
                'file_exists_storage' => Storage::disk('public')->exists($firstBuku->sampul_buku ?? ''),
                'full_path' => storage_path('app/public/' . ($firstBuku->sampul_buku ?? '')),
                'public_url' => asset('storage/' . ($firstBuku->sampul_buku ?? '')),
            ]);
        }

        return view('buku.index', compact('bukus', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('buku.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validation rules
        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'tahun' => 'required|integer|min:1000|max:' . date('Y'),
            'sinopsis' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'sampul_buku' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ], [
            'judul.required' => 'Judul buku wajib diisi!',
            'pengarang.required' => 'Nama pengarang wajib diisi!',
            'tahun.required' => 'Tahun terbit wajib diisi!',
            'tahun.integer' => 'Tahun harus berupa angka!',
            'stok.required' => 'Stok wajib diisi!',
            'stok.integer' => 'Stok harus berupa angka!',
            'stok.min' => 'Stok minimal 0!',
            'sampul_buku.image' => 'File harus berupa gambar!',
            'sampul_buku.mimes' => 'Format gambar harus jpeg, png, jpg, atau gif!',
            'sampul_buku.max' => 'Ukuran gambar maksimal 2MB!',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('buku.create')
                ->withErrors($validator)
                ->withInput();
        }

        // Prepare data
        $data = $request->only([
            'judul',
            'pengarang',
            'tahun',
            'sinopsis',
            'stok'
        ]);

        // Handle file upload
        if ($request->hasFile('sampul_buku')) {
            $file = $request->file('sampul_buku');
            
            // Generate unique filename
            $filename = time() . '_' . $file->getClientOriginalName();
            
            // Store in public/sampul directory
            $path = $file->storeAs('sampul', $filename, 'public');
            
            $data['sampul_buku'] = $path;

            // ✅ DEBUG: Cek file tersimpan
            \Log::info('UPLOAD FILE:', [
                'filename' => $filename,
                'path' => $path,
                'full_path' => storage_path('app/public/' . $path),
                'file_exists' => Storage::disk('public')->exists($path),
                'public_url' => asset('storage/' . $path),
            ]);
        } else {
            // ✅ DEBUG: Tidak ada file diupload
            \Log::info('TIDAK ADA FILE UPLOAD');
        }

        // Save to database
        try {
            $buku = Buku::create($data);
            
            return redirect()
                ->route('buku.index')
                ->with('success', '✅ Berhasil menambahkan buku "' . $buku->judul . '"!');
                
        } catch (\Exception $e) {
            return redirect()
                ->route('buku.create')
                ->with('error', '❌ Gagal menambahkan buku: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $buku = Buku::find($id);
        
        if (!$buku) {
            return redirect()
                ->route('buku.index')
                ->with('error', '❌ Buku tidak ditemukan!');
        }

        // ✅ DEBUG: Cek data buku
        \Log::info('SHOW BUKU:', [
            'id' => $buku->id,
            'judul' => $buku->judul,
            'sampul_buku' => $buku->sampul_buku,
            'file_exists' => Storage::disk('public')->exists($buku->sampul_buku ?? ''),
            'public_url' => asset('storage/' . ($buku->sampul_buku ?? '')),
        ]);

        return view('buku.show', compact('buku'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $buku = Buku::find($id);
        
        if (!$buku) {
            return redirect()
                ->route('buku.index')
                ->with('error', '❌ Buku tidak ditemukan!');
        }

        return view('buku.edit', compact('buku'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        $buku = Buku::find($id);
        
        if (!$buku) {
            return redirect()
                ->route('buku.index')
                ->with('error', '❌ Buku tidak ditemukan!');
        }

        // Validation rules
        $validator = Validator::make($request->all(), [
            'judul' => 'required|string|max:255',
            'pengarang' => 'required|string|max:255',
            'tahun' => 'required|integer|min:1000|max:' . date('Y'),
            'sinopsis' => 'nullable|string',
            'stok' => 'required|integer|min:0',
            'sampul_buku' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        if ($validator->fails()) {
            return redirect()
                ->route('buku.edit', $id)
                ->withErrors($validator)
                ->withInput();
        }

        // Prepare data
        $data = $request->only([
            'judul',
            'pengarang',
            'tahun',
            'sinopsis',
            'stok'
        ]);

        // Handle file upload
        if ($request->hasFile('sampul_buku')) {
            // Delete old image
            if ($buku->sampul_buku && Storage::disk('public')->exists($buku->sampul_buku)) {
                Storage::disk('public')->delete($buku->sampul_buku);
            }

            $file = $request->file('sampul_buku');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('sampul', $filename, 'public');
            $data['sampul_buku'] = $path;

            // ✅ DEBUG: Cek file update
            \Log::info('UPDATE FILE:', [
                'filename' => $filename,
                'path' => $path,
                'file_exists' => Storage::disk('public')->exists($path),
                'public_url' => asset('storage/' . $path),
            ]);
        }

        // Update database
        try {
            $buku->update($data);
            
            return redirect()
                ->route('buku.index')
                ->with('success', '✅ Berhasil mengupdate buku "' . $buku->judul . '"!');
                
        } catch (\Exception $e) {
            return redirect()
                ->route('buku.edit', $id)
                ->with('error', '❌ Gagal mengupdate buku: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $buku = Buku::find($id);
        
        if (!$buku) {
            return redirect()
                ->route('buku.index')
                ->with('error', '❌ Buku tidak ditemukan!');
        }

        try {
            // Delete image if exists
            if ($buku->sampul_buku && Storage::disk('public')->exists($buku->sampul_buku)) {
                Storage::disk('public')->delete($buku->sampul_buku);
            }

            $judul = $buku->judul;
            $buku->delete();
            
            return redirect()
                ->route('buku.index')
                ->with('success', '✅ Berhasil menghapus buku "' . $judul . '"!');
                
        } catch (\Exception $e) {
            return redirect()
                ->route('buku.index')
                ->with('error', '❌ Gagal menghapus buku: ' . $e->getMessage());
        }
    }

    /**
     * ✅ TAMBAHAN: Route untuk test gambar
     */
    public function testImage()
    {
        $buku = Buku::first();
        
        if (!$buku) {
            return response()->json(['message' => 'Tidak ada data buku']);
        }
        
        return response()->json([
            'judul' => $buku->judul,
            'sampul_buku' => $buku->sampul_buku,
            'file_exists_storage' => Storage::disk('public')->exists($buku->sampul_buku ?? ''),
            'full_path' => storage_path('app/public/' . ($buku->sampul_buku ?? '')),
            'public_url' => asset('storage/' . ($buku->sampul_buku ?? '')),
            'storage_link_exists' => is_dir(public_path('storage')),
        ]);
    }

    /**
     * ✅ TAMBAHAN: Export data buku ke PDF
     */
    public function exportPdf()
    {
        $bukus = Buku::all();
        
        $data = [
            'title' => 'Data Buku',
            'bukus' => $bukus,
            'total' => $bukus->count(),
            'tanggal' => now()->format('d-m-Y H:i:s'),
        ];
        
        $pdf = PDF::loadView('buku.pdf', $data);
        
        return $pdf->download('data-buku-' . date('Y-m-d') . '.pdf');
    }

}