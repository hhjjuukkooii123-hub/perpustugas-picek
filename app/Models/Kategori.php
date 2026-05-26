<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kategori extends Model
{
    // Nama tabel
    protected $table = 'kategoris';

    // Kolom yang boleh diisi
    protected $fillable = [
        'nama'
    ];
}