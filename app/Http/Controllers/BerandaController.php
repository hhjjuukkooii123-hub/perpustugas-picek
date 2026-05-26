<?php

namespace App\Http\Controllers;

use App\Models\Berita; 

class BerandaController extends Controller
{
    public function index()
    {
        $beritas = Berita::latest('tanggal_publikasi')->take(6)->get();
       
        $buku_baru = collect(); 

        return view('uinoakun.beranda', compact('beritas', 'buku_baru'));
    }
}