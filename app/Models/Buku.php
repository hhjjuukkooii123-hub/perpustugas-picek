<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Buku extends Model
{
    protected $table = 'bukus';

    protected $fillable = [
        'judul',
        'genre',
        'kategori',
        'cover',
        'deskripsi_singkat',
        'tagline',
        'isi',
        'penulis',
        'penerbit',
        'tanggal_terbit',
        'slug',
        'is_baru',
        'stok',
    ];

    protected $casts = [
        'tanggal_terbit' => 'date',
        'is_baru'        => 'boolean',
    ];

    public function peminjaman(): HasMany
    {
        return $this->hasMany(Peminjaman::class, 'buku_id');
    }

    /**
     * Cek apakah buku masih tersedia (stok > 0)
     */
    public function tersedia(): bool
    {
        // Jika kolom stok belum ada, anggap tersedia
        if (!isset($this->stok)) return true;
        return $this->stok > 0;
    }

    public function kategori()
{
    return $this->belongsTo(Kategori::class);
}

}