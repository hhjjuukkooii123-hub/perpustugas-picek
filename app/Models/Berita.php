<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Berita extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul',
        'deskripsi_singkat',
        'gambar',
        'tanggal_publikasi',
    ];

    // Tambahkan casting agar tanggal_publikasi menjadi Carbon instance
    protected $casts = [
        'tanggal_publikasi' => 'date',
    ];
}