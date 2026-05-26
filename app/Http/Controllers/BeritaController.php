<?php

namespace App\Http\Controllers;

use App\Models\Berita;
use Illuminate\Http\Request;
class BeritaController extends Controller
{
    public function index()
    {
        $beritas = Berita::orderBy('tanggal_publikasi', 'desc')->get();
        return view('uinoakun.beranda', compact('beritas'));
    }

    public function show($id)
    {
        $berita = Berita::findOrFail($id);
        return view('uinoakun.beritadetail', compact('berita'));
    }
}
