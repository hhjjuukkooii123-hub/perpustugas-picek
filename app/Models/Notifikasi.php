<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Notifikasi extends Model
{
    use HasFactory;

    protected $table = 'notifikasis'; // pastikan nama tabelnya benar

    protected $fillable = [
        'user_id',
        'type',           // peminjaman, pengembalian, welcome, dll
        'title',
        'message',
        'data',           // JSON untuk data tambahan (buku, tanggal, dll)
        'is_read',
        'read_at'
    ];

    protected $casts = [
        'data' => 'array',
        'is_read' => 'boolean',
        'read_at' => 'datetime',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Scope
    public function scopeUnread($query)
    {
        return $query->where('is_read', false);
    }
}