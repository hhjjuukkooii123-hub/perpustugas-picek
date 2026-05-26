<?php

namespace App\Http\Controllers;

use App\Models\Ulasan;
use App\Models\Buku;
use Illuminate\Http\Request;

class UlasanController extends Controller
{
    public function index()
    {
        $ulasan = Ulasan::with(['user', 'buku'])
            ->where('status', 'approved')
            ->latest()
            ->get();

        $ulasanJson = $ulasan->map(function($u) {
            return [
                'id'      => $u->id,
                'judul'   => $u->buku->judul ?? '-',
                'penulis' => $u->buku->penulis ?? '-',
                'rating'  => $u->rating,
                'komentar'=> \Illuminate\Support\Str::limit($u->komentar, 100),
                'url'     => route('ulasan.detail', $u->id),
                'cover'   => $u->buku->cover ? asset('storage/' . $u->buku->cover) : null, 
            ];
        });

        return view('uinoakun.ulasan', compact('ulasan', 'ulasanJson'));
    }

    public function show($id)
    {
        $ulasan = Ulasan::with(['user', 'buku'])->findOrFail($id);
        return view('uinoakun.ulasandetail', compact('ulasan'));
    }

    public function semua()
    {
        $ulasan = Ulasan::with(['user', 'buku'])
            ->where('status', 'approved')
            ->latest()
            ->get();
        return view('uinoakun.ulasansemua', compact('ulasan'));
    }

    // ✅ TAMBAH INI
    public function ketik($id)
    {
        $buku = Buku::findOrFail($id);
        return view('uinoakun.ulasanketik', compact('buku'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'buku_id' => 'required|exists:bukus,id',
            'rating'  => 'required|numeric|min:1|max:5',
            'komentar'=> 'nullable|string',
        ]);

        Ulasan::create([
            'user_id' => auth()->id(),
            'buku_id' => $request->buku_id,
            'rating'  => $request->rating,
            'komentar'=> $request->komentar,
            'status'  => 'pending',
        ]);

        return redirect()->route('ulasan')->with('success', 'Ulasan dikirim! Menunggu persetujuan admin.');
    }

    public function ulasanjay()
    {
        $ulasan = Ulasan::with(['user', 'buku'])->latest()->get();
        return view('petugas.ulasanjay', compact('ulasan'));
    }

    public function manage()
    {
        $ulasan = Ulasan::with(['user', 'buku'])->latest()->get();
        return view('admin.ulasanih', compact('ulasan'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,deleted',
        ]);

        $ulasan = Ulasan::findOrFail($id);
        $ulasan->update(['status' => $request->status]);

        return back()->with('success', 'Status ulasan diperbarui!');
    }
}