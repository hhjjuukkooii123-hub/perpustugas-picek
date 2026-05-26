<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Buku;
use App\Models\Kategori;
use Illuminate\Support\Facades\Storage;

class BukuController extends Controller
{
    // ──────────────────────────────── USER ────────────────────────────────
    public function index()
    {
        $buku = Buku::all();
        $kategoris = Kategori::all();
        return view('uinoakun.buku', compact('buku', 'kategoris'));
    }

    public function show($id)
    {
        $buku = Buku::findOrFail($id);
        return view('uinoakun.bukuform', compact('buku'));
    }

    public function detail($id)
    {
        $buku = Buku::findOrFail($id);
        return view('uinoakun.buku_detail', compact('buku'));
    }

    public function bukubaru()
    {
        return view('uinoakun.bukubaru');
    }

    public function byKategori($kategori)
    {
        $buku = Buku::where('kategori', $kategori)->get();
        $kategoris = Kategori::all();
        return view('uinoakun.buku', compact('buku', 'kategoris', 'kategori'));
    }

    // API untuk user (filter buku via AJAX)
public function apiByKategori($kategori)
{
    $buku = Buku::where('kategori', $kategori)->get();

    $buku->transform(function ($item) {
        $item->cover = $item->cover 
            ? asset('storage/' . $item->cover) 
            : null;
        return $item;
    });

    return response()->json(['buku' => $buku]);
}

    // ──────────────────────────────── PETUGAS ─────────────────────────────
    public function katalog()
    {
        return view('petugas.katalogbuku');
    }

    // ──────────────────────────────── ADMIN ───────────────────────────────
    public function manage()
    {
        // Karena kolom 'kategori' adalah string (bukan foreign key), kita tidak pakai relasi.
        $bukus = Buku::orderBy('judul')->get();
        $kategoris = Kategori::orderBy('nama')->get();
        return view('admin.managebuku', compact('bukus', 'kategoris'));
    }

    // CREATE
    public function store(Request $request)
    {
        $request->validate([
            'judul'   => 'required|string|max:255',
            'isbn'    => 'required|string|max:30',
            'penulis' => 'required|string|max:255',
            'stok'    => 'required|integer|min:0',
            'kategori'=> 'required|string|max:255',
            'gambar'  => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->only(['judul', 'isbn', 'penulis', 'stok', 'kategori']);

        // Upload gambar jika ada
        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('buku', 'public');
            $data['gambar'] = $path;
        }

        $buku = Buku::create($data);

        return response()->json([
            'success'   => true,
            'id'        => $buku->id,
            'cover_url' => $buku->gambar ? asset('storage/' . $buku->gambar) : null,
        ]);
    }

    // UPDATE
    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $request->validate([
            'judul'   => 'required|string|max:255',
            'isbn'    => 'required|string|max:30',
            'penulis' => 'required|string|max:255',
            'stok'    => 'required|integer|min:0',
            'kategori'=> 'required|string|max:255',
            'gambar'  => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ]);

        $data = $request->only(['judul', 'isbn', 'penulis', 'stok', 'kategori']);

        // Upload gambar baru jika ada
        if ($request->hasFile('gambar')) {
            // Hapus gambar lama jika ada
            if ($buku->gambar && Storage::disk('public')->exists($buku->gambar)) {
                Storage::disk('public')->delete($buku->gambar);
            }
            $path = $request->file('gambar')->store('buku', 'public');
            $data['gambar'] = $path;
        }

        $buku->update($data);

        return response()->json([
            'success'   => true,
            'cover_url' => $buku->gambar ? asset('storage/' . $buku->gambar) : null,
        ]);
    }

    // DELETE
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        // Hapus gambar dari storage jika ada
        if ($buku->gambar && Storage::disk('public')->exists($buku->gambar)) {
            Storage::disk('public')->delete($buku->gambar);
        }

        $buku->delete();

        return response()->json(['success' => true]);
    }
}