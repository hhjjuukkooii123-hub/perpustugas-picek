<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class BukuAdminController extends Controller
{
    public function index()
    {
        $bukus = Buku::latest()->get();
        return view('admin.buku_index', compact('bukus'));
    }

    public function create()
    {
        return view('admin.buku_form', ['buku' => null]);
    }

    public function store(Request $request)
    {
        $request->validate([
            'judul' => 'required|string|max:255',
            'genre' => 'required|string|max:100',
            'deskripsi_singkat' => 'required|string',
            'tagline' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['judul', 'genre', 'deskripsi_singkat', 'tagline']);

        if ($request->hasFile('gambar')) {
            $path = $request->file('gambar')->store('buku', 'public');
            $data['gambar'] = $path;
        }

        Buku::create($data);
        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        return view('admin.buku_form', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);

        $request->validate([
            'judul' => 'required|string|max:255',
            'genre' => 'required|string|max:100',
            'deskripsi_singkat' => 'required|string',
            'tagline' => 'nullable|string',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->only(['judul', 'genre', 'deskripsi_singkat', 'tagline']);

        if ($request->hasFile('gambar')) {
            if ($buku->gambar && Storage::disk('public')->exists($buku->gambar)) {
                Storage::disk('public')->delete($buku->gambar);
            }
            $path = $request->file('gambar')->store('buku', 'public');
            $data['gambar'] = $path;
        }

        $buku->update($data);
        return redirect()->route('admin.buku.index')->with('success', 'Buku berhasil diupdate.');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        if ($buku->gambar && Storage::disk('public')->exists($buku->gambar)) {
            Storage::disk('public')->delete($buku->gambar);
        }
        $buku->delete();
        return redirect()->route('admin.buku.index')->with('success', 'Buku dihapus.');
    }
}